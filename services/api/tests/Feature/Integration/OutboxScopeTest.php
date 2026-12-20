<?php

declare(strict_types=1);

namespace Tests\Feature\Integration;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use App\Modules\SharedServices\Notifications\Services\OutboxService;
use App\Modules\SharedServices\Webhooks\Models\WebhookDelivery;
use App\Modules\SharedServices\Webhooks\Models\WebhookSubscription;
use App\Modules\SharedServices\Webhooks\Services\WebhookDispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Organisation scope on outbox events (Slice 18): a scoped event reaches only subscribers of the same organisation. */
final class OutboxScopeTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const string SECRET = 'whsec_synthetic_secret_for_scope_tests_0123456789';

    private const string EVENT = 'appointment.confirmed';

    private const string URL = 'https://partner.test/hooks/clinical';

    protected function setUp(): void
    {
        parent::setUp();

        if (blank(config('app.key'))) {
            config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        }

        $this->createCareScenario();

        $systemId = (string) Str::uuid();
        DB::table('external_systems')->insert([
            'id' => $systemId, 'workspace_id' => $this->workspace, 'name' => 'Synthetic Partner Hospital',
            'system_key' => 'synthetic-partner', 'adapter_type' => 'fhir_r4', 'status' => 'active', 'version' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $connectionId = (string) Str::uuid();
        DB::table('system_connections')->insert([
            'id' => $connectionId, 'external_system_id' => $systemId, 'workspace_id' => $this->workspace,
            'credential_hash' => hash('sha256', 'synthetic-partner-credential'), 'status' => 'active', 'allowed_direction' => 'inbound',
            'activated_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);

        WebhookSubscription::query()->create([
            'connection_id' => $connectionId, 'event_type' => self::EVENT, 'target_url' => self::URL,
            'secret_encrypted' => self::SECRET, 'status' => 'active',
        ]);
    }

    /** One event, unscoped when no workspace is given. */
    private function record(?string $workspaceId): OutboxEvent
    {
        return app(OutboxService::class)->record(self::EVENT, 'appointment', (string) Str::uuid(), ['appointmentId' => (string) Str::uuid()], workspaceId: $workspaceId);
    }

    public function test_a_consent_granted_event_carries_the_recipient_workspace_organisation(): void
    {
        $id = $this->grant([['recordKind' => 'observation', 'action' => 'read']])->assertCreated()->json('id');

        $event = OutboxEvent::query()->where('event_type', 'consent.granted')->sole();

        $this->assertSame($id, $event->subject_id);
        $this->assertSame($this->org, $event->organization_id);
    }

    public function test_a_scoped_event_reaches_only_subscribers_of_the_same_organisation(): void
    {
        Http::fake(['partner.test/*' => Http::response(['ok' => true], 200)]);

        $otherWorkspace = $this->as(User::factory()->create(['name' => 'Bea Buyer']))
            ->postJson('/api/v1/onboarding/organization', ['name' => 'Blue Clinic', 'slug' => 'blue', 'organizationType' => 'clinic'])
            ->assertCreated()->json('workspaceId');

        $own = $this->record($this->workspace);
        $foreign = $this->record($otherWorkspace);

        $this->assertSame($this->org, $own->organization_id);
        $this->assertNotNull($foreign->organization_id);
        $this->assertNotSame($this->org, $foreign->organization_id);

        $summary = app(WebhookDispatcher::class)->dispatchDue();

        $this->assertSame(1, $summary['deliveries']);
        $delivery = WebhookDelivery::query()->sole();
        $this->assertSame($own->id, $delivery->outbox_event_id);
        $this->assertSame(WebhookDelivery::STATUS_DELIVERED, $delivery->status);
        $this->assertNotNull($foreign->fresh()->processed_at);
        $this->assertSame(0, WebhookDelivery::query()->where('outbox_event_id', $foreign->id)->count());
    }

    public function test_an_unscoped_event_still_reaches_every_active_subscriber(): void
    {
        Http::fake(['partner.test/*' => Http::response(['ok' => true], 200)]);

        $event = $this->record(null);

        $this->assertNull($event->organization_id);
        $this->assertSame(1, app(WebhookDispatcher::class)->dispatchDue()['delivered']);
        $this->assertSame($event->id, WebhookDelivery::query()->sole()->outbox_event_id);
    }
}
