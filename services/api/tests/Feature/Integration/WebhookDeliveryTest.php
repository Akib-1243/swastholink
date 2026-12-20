<?php

declare(strict_types=1);

namespace Tests\Feature\Integration;

use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use App\Modules\SharedServices\Notifications\Services\OutboxService;
use App\Modules\SharedServices\Webhooks\Models\WebhookDelivery;
use App\Modules\SharedServices\Webhooks\Models\WebhookSubscription;
use App\Modules\SharedServices\Webhooks\Services\WebhookDispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

/** Transactional outbox and signed webhook delivery (gap G-10). */
final class WebhookDeliveryTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    private const string SECRET = 'whsec_synthetic_secret_for_delivery_tests_0123456789';

    private const string EVENT = 'appointment.confirmed';

    private const string URL = 'https://partner.test/hooks/clinical';

    private WebhookSubscription $subscription;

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
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function emit(string $type = self::EVENT, array $payload = ['appointmentId' => '00000000-0000-4000-8000-000000000001']): OutboxEvent
    {
        return app(OutboxService::class)->record($type, 'appointment', (string) Str::uuid(), $payload);
    }

    public function test_a_due_event_is_delivered_once_with_a_valid_signature(): void
    {
        Http::fake(['partner.test/*' => Http::response(['ok' => true], 200)]);
        $event = $this->emit();

        $summary = app(WebhookDispatcher::class)->dispatchDue();

        $this->assertSame(['events' => 1, 'deliveries' => 1, 'delivered' => 1, 'failed' => 0, 'retried' => 0, 'skipped' => 0], $summary);
        Http::assertSentCount(1);
        Http::assertSent(function (ClientRequest $request) use ($event): bool {
            $body = $request->body();

            return $request->url() === self::URL
                && $request->hasHeader('X-Webhook-Id', $event->id)
                && $request->hasHeader('X-Webhook-Event', self::EVENT)
                && $request->hasHeader('X-Signature', 'sha256='.hash_hmac('sha256', $body, self::SECRET))
                && ($request->data()['id'] ?? null) === $event->id
                && ($request->data()['type'] ?? null) === self::EVENT
                && ($request->data()['data']['appointmentId'] ?? null) === '00000000-0000-4000-8000-000000000001';
        });

        $delivery = WebhookDelivery::query()->sole();
        $this->assertSame(WebhookDelivery::STATUS_DELIVERED, $delivery->status);
        $this->assertSame(200, $delivery->response_code);
        $this->assertSame(1, $delivery->attempts);
        $this->assertNotNull($delivery->delivered_at);
        $this->assertNotNull($event->fresh()->processed_at);

        // A second run sends nothing again.
        $again = app(WebhookDispatcher::class)->dispatchDue();
        $this->assertSame(0, $again['deliveries']);
        Http::assertSentCount(1);
        $this->assertSame(1, WebhookDelivery::query()->count());
    }

    public function test_paused_disabled_or_other_event_subscriptions_receive_nothing(): void
    {
        Http::fake();
        $this->subscription->forceFill(['status' => 'paused'])->save();
        $event = $this->emit();

        $this->assertSame(0, app(WebhookDispatcher::class)->dispatchDue()['deliveries']);
        Http::assertNothingSent();
        $this->assertNotNull($event->fresh()->processed_at);
        $this->assertSame(0, WebhookDelivery::query()->count());

        $this->subscription->forceFill(['status' => 'active'])->save();
        $other = $this->emit('lab.report.published');

        $this->assertSame(0, app(WebhookDispatcher::class)->dispatchDue()['deliveries']);
        Http::assertNothingSent();
        $this->assertNotNull($other->fresh()->processed_at);
        $this->assertSame(0, WebhookDelivery::query()->count());
    }

    public function test_a_failed_delivery_is_retried_with_backoff_and_fails_after_max_attempts(): void
    {
        Http::fake(['partner.test/*' => Http::response(['error' => 'down'], 500)]);
        $event = $this->emit();

        $first = app(WebhookDispatcher::class)->dispatchDue();
        $this->assertSame(1, $first['retried']);

        $delivery = WebhookDelivery::query()->sole();
        $this->assertSame(WebhookDelivery::STATUS_PENDING, $delivery->status);
        $this->assertSame(1, $delivery->attempts);
        $this->assertSame(500, $delivery->response_code);
        $this->assertTrue($delivery->next_attempt_at->isFuture());
        Http::assertSentCount(1);

        // Too early: nothing is sent.
        $this->assertSame(1, app(WebhookDispatcher::class)->dispatchDue()['skipped']);
        Http::assertSentCount(1);

        for ($attempt = 2; $attempt <= WebhookDispatcher::MAX_ATTEMPTS; $attempt++) {
            $this->travel(2)->hours();
            app(WebhookDispatcher::class)->dispatchDue();
        }

        $delivery->refresh();
        $this->assertSame(WebhookDispatcher::MAX_ATTEMPTS, $delivery->attempts);
        $this->assertSame(WebhookDelivery::STATUS_FAILED, $delivery->status);
        $this->assertNull($delivery->next_attempt_at);
        $this->assertNotNull($event->fresh()->processed_at);
        Http::assertSentCount(WebhookDispatcher::MAX_ATTEMPTS);
    }

    public function test_the_outbox_recorder_refuses_a_malformed_event(): void
    {
        $outbox = app(OutboxService::class);

        try {
            $outbox->record('', 'appointment', (string) Str::uuid());
            $this->fail('An empty event type was accepted.');
        } catch (InvalidArgumentException) {
            // expected
        }

        $this->expectException(InvalidArgumentException::class);
        $outbox->record(self::EVENT, 'appointment', 'not-a-uuid');
    }
}
