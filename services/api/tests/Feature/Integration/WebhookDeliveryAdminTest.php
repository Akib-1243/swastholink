<?php

declare(strict_types=1);

namespace Tests\Feature\Integration;

use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use App\Modules\SharedServices\Notifications\Services\OutboxService;
use App\Modules\SharedServices\Webhooks\Models\WebhookDelivery;
use App\Modules\SharedServices\Webhooks\Models\WebhookSubscription;
use App\Modules\SharedServices\Webhooks\Services\WebhookDispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

/** The dead-letter view of webhook deliveries (Slice 13): list, read and retry the failed ones. */
final class WebhookDeliveryAdminTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    private const string SECRET = 'whsec_synthetic_secret_for_admin_tests_0123456789';

    private const string EVENT = 'appointment.confirmed';

    private const string URL = 'https://partner.test/hooks/clinical';

    private const string BASE = '/api/v1/shared-services/webhooks/deliveries';

    private WebhookSubscription $subscription;

    /** What the partner's endpoint answers; one fake serves every call in a test. */
    private int $partnerStatus = 500;

    protected function setUp(): void
    {
        parent::setUp();

        if (blank(config('app.key'))) {
            config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        }

        $this->createScenario();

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

        $this->subscription = WebhookSubscription::query()->create([
            'connection_id' => $connectionId, 'event_type' => self::EVENT, 'target_url' => self::URL,
            'secret_encrypted' => self::SECRET, 'status' => 'active',
        ]);

        Http::fake(fn () => Http::response(['status' => $this->partnerStatus], $this->partnerStatus));
    }

    /** Emits one event and lets the dispatcher fail it MAX_ATTEMPTS times. */
    private function failedDelivery(): WebhookDelivery
    {
        app(OutboxService::class)->record(self::EVENT, 'appointment', (string) Str::uuid(), ['appointmentId' => (string) Str::uuid()]);

        for ($attempt = 1; $attempt <= WebhookDispatcher::MAX_ATTEMPTS; $attempt++) {
            app(WebhookDispatcher::class)->dispatchDue();
            $this->travel(2)->hours();
        }
        $this->travelBack();

        $delivery = WebhookDelivery::query()->sole();
        $this->assertSame(WebhookDelivery::STATUS_FAILED, $delivery->status);

        return $delivery;
    }

    public function test_a_workspace_manager_lists_and_reads_a_failed_delivery(): void
    {
        $delivery = $this->failedDelivery();

        $list = $this->as($this->owner)->getJson(self::BASE.'?status=failed')->assertOk();
        $list->assertJsonPath('data.0.id', $delivery->id);
        $list->assertJsonPath('data.0.eventType', self::EVENT);
        $list->assertJsonPath('data.0.targetUrl', self::URL);
        $list->assertJsonPath('data.0.status', 'failed');
        $list->assertJsonPath('data.0.attempts', WebhookDispatcher::MAX_ATTEMPTS);
        $list->assertJsonPath('data.0.responseCode', 500);

        $this->as($this->owner)->getJson(self::BASE.'/'.$delivery->id)
            ->assertOk()
            ->assertJsonPath('id', $delivery->id)
            ->assertJsonPath('outboxEventId', $delivery->outbox_event_id);
    }

    public function test_other_users_cannot_see_or_retry_a_delivery(): void
    {
        $delivery = $this->failedDelivery();

        $this->as($this->member)->getJson(self::BASE)->assertOk()->assertJsonCount(0, 'data');
        $this->as($this->member)->getJson(self::BASE.'/'.$delivery->id)->assertNotFound();
        $this->as($this->member)->postJson(self::BASE.'/'.$delivery->id.'/retry')->assertNotFound();
        $this->as($this->outsider)->getJson(self::BASE.'/'.$delivery->id)->assertNotFound();
        $this->as($this->outsider)->postJson(self::BASE.'/'.$delivery->id.'/retry')->assertNotFound();
        $this->as($this->owner)->getJson(self::BASE.'/'.(string) Str::uuid())->assertNotFound();

        $this->assertSame(WebhookDelivery::STATUS_FAILED, $delivery->fresh()->status);
    }

    public function test_retrying_a_failed_delivery_requeues_it_and_the_next_run_delivers_it(): void
    {
        $delivery = $this->failedDelivery();

        $this->partnerStatus = 200;

        $this->as($this->owner)->postJson(self::BASE.'/'.$delivery->id.'/retry')
            ->assertOk()
            ->assertJsonPath('status', 'pending')
            ->assertJsonPath('attempts', 0);

        $event = OutboxEvent::query()->findOrFail($delivery->outbox_event_id);
        $this->assertNull($event->processed_at);

        $summary = app(WebhookDispatcher::class)->dispatchDue();
        $this->assertSame(1, $summary['delivered']);

        $delivery->refresh();
        $this->assertSame(WebhookDelivery::STATUS_DELIVERED, $delivery->status);
        $this->assertSame(1, $delivery->attempts);
        $this->assertNotNull($event->fresh()->processed_at);
    }

    public function test_only_a_failed_delivery_can_be_retried(): void
    {
        $this->partnerStatus = 200;
        app(OutboxService::class)->record(self::EVENT, 'appointment', (string) Str::uuid(), ['appointmentId' => (string) Str::uuid()]);
        app(WebhookDispatcher::class)->dispatchDue();

        $delivery = WebhookDelivery::query()->sole();
        $this->assertSame(WebhookDelivery::STATUS_DELIVERED, $delivery->status);

        $this->as($this->owner)->postJson(self::BASE.'/'.$delivery->id.'/retry')->assertStatus(409);
        $this->assertSame(WebhookDelivery::STATUS_DELIVERED, $delivery->fresh()->status);
    }
}
