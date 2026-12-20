<?php

declare(strict_types=1);

namespace Tests\Feature\Consent;

use App\Modules\Privacy\ConsentManagement\Jobs\ExpireConsentGrants;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Outbox producer for consent expiry (Slice 14): a lapsed consent writes one consent.expired event. */
final class ConsentExpiryOutboxTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const string PATH = '/api/v1/consents';

    private const array READ = ['recordKind' => 'observation', 'action' => 'read'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    private function expire(): void
    {
        dispatch_sync(new ExpireConsentGrants);
    }

    public function test_a_lapsed_consent_writes_one_consent_expired_event_and_a_second_run_writes_none(): void
    {
        $id = $this->grant([self::READ])->assertCreated()->json('id');

        // Still inside its 30 days: nothing to announce.
        $this->expire();
        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'consent.expired')->count());

        $this->travel(31)->days();
        $this->expire();
        $this->expire();

        $events = OutboxEvent::query()->where('event_type', 'consent.expired')->get();
        $this->assertCount(1, $events);
        $event = $events->first();
        $this->assertSame('consent', $event->subject_type);
        $this->assertSame($id, $event->subject_id);
        $this->assertSame(['consentId' => $id, 'patientId' => $this->patient], $event->payload);
        $this->assertNull($event->processed_at);
        $this->assertSame(0, $event->attempts);

        // The consent row is untouched: expiry is still read from the end date, and it reads as expired.
        $consent = Consent::query()->findOrFail($id);
        $this->assertSame('active', $consent->status->value);
        $this->as($this->patientUser)->getJson(self::PATH."/{$id}")->assertOk()->assertJsonPath('status', 'expired');
    }

    public function test_a_revoked_consent_is_never_announced_as_expired(): void
    {
        $id = $this->grant([self::READ])->assertCreated()->json('id');
        $this->as($this->patientUser)->postJson(self::PATH."/{$id}/revoke")->assertOk()->assertJsonPath('status', 'revoked');

        $this->travel(31)->days();
        $this->expire();

        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'consent.expired')->count());
        $this->assertSame(1, OutboxEvent::query()->where('event_type', 'consent.revoked')->count());
    }

    public function test_the_daily_maintenance_command_runs_the_expiry_job(): void
    {
        $id = $this->grant([self::READ])->assertCreated()->json('id');

        $this->travel(31)->days();
        $this->artisan('platform:maintain')->assertSuccessful();

        $events = OutboxEvent::query()->where('event_type', 'consent.expired')->get();
        $this->assertCount(1, $events);
        $this->assertSame($id, $events->first()->subject_id);
    }
}
