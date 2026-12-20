<?php

declare(strict_types=1);

namespace Tests\Feature\Consent;

use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Outbox producers for consent (Slice 9): granting writes consent.granted, revoking writes consent.revoked; refusals write none. */
final class ConsentOutboxTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const string PATH = '/api/v1/consents';

    private const array READ = ['recordKind' => 'observation', 'action' => 'read'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_granting_consent_writes_one_consent_granted_event(): void
    {
        $id = $this->grant([self::READ])->assertCreated()->assertJsonPath('status', 'active')->json('id');

        $events = OutboxEvent::query()->where('event_type', 'consent.granted')->get();
        $this->assertCount(1, $events);
        $event = $events->first();
        $this->assertSame('consent', $event->subject_type);
        $this->assertSame($id, $event->subject_id);
        $this->assertSame(['consentId' => $id, 'patientId' => $this->patient], $event->payload);
        $this->assertNull($event->processed_at);
        $this->assertSame(0, $event->attempts);
        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'consent.revoked')->count());
    }

    public function test_revoking_consent_writes_one_consent_revoked_event_and_keeps_the_granted_one(): void
    {
        $id = $this->grant([self::READ])->assertCreated()->json('id');

        $this->as($this->patientUser)->postJson(self::PATH."/{$id}/revoke")->assertOk()->assertJsonPath('status', 'revoked');

        $revoked = OutboxEvent::query()->where('event_type', 'consent.revoked')->get();
        $this->assertCount(1, $revoked);
        $event = $revoked->first();
        $this->assertSame('consent', $event->subject_type);
        $this->assertSame($id, $event->subject_id);
        $this->assertSame(['consentId' => $id, 'patientId' => $this->patient], $event->payload);
        $this->assertSame(1, OutboxEvent::query()->where('event_type', 'consent.granted')->count());
    }

    public function test_refused_grants_and_revokes_write_no_event(): void
    {
        // A duplicate live consent for the same purpose is a conflict.
        $id = $this->grant([self::READ])->assertCreated()->json('id');
        $this->grant([self::READ])->assertConflict();
        $this->assertSame(1, OutboxEvent::query()->where('event_type', 'consent.granted')->count());

        // Only the patient revokes; a doctor is refused and an unrelated user cannot see the consent.
        $this->as($this->doctor)->postJson(self::PATH."/{$id}/revoke")->assertForbidden();
        $this->as($this->rival)->postJson(self::PATH."/{$id}/revoke")->assertNotFound();
        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'consent.revoked')->count());
    }
}
