<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\AssertsOutboxPayload;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

/** Outbox producer for encounter completion (Slice 15): ending a visit writes one encounter.completed event. */
final class EncounterOutboxTest extends TestCase
{
    use AssertsOutboxPayload, ClinicalScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
    }

    private function start(): string
    {
        return $this->enter('encounters', ['encounterType' => 'outpatient'])->assertCreated()->json('id');
    }

    public function test_completing_an_encounter_writes_one_encounter_completed_event(): void
    {
        $id = $this->start();
        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'encounter.completed')->count());

        $this->as($this->doctor)->postJson("/api/v1/encounters/{$id}/complete", ['version' => 1, 'endedAt' => '2026-01-02T09:30:00Z'])
            ->assertOk()->assertJsonPath('status', 'completed');

        $events = OutboxEvent::query()->where('event_type', 'encounter.completed')->get();
        $this->assertCount(1, $events);
        $event = $events->first();
        $this->assertSame('encounter', $event->subject_type);
        $this->assertSame($id, $event->subject_id);
        $this->assertSamePayload(['encounterId' => $id, 'patientId' => $this->patient], $event->payload);
        $this->assertNull($event->processed_at);
        $this->assertSame(0, $event->attempts);
    }

    public function test_refused_completions_write_no_event(): void
    {
        $id = $this->start();
        $path = "/api/v1/encounters/{$id}/complete";

        $this->postJson($path, ['version' => 1, 'endedAt' => '2026-01-02T08:00:00Z'])->assertUnprocessable();
        $this->postJson($path, ['version' => 9, 'endedAt' => '2026-01-02T09:30:00Z'])->assertConflict();
        $this->as($this->patientUser)->postJson($path, ['version' => 1])->assertForbidden();

        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'encounter.completed')->count());
    }

    public function test_a_second_completion_is_refused_and_writes_no_second_event(): void
    {
        $id = $this->start();
        $path = "/api/v1/encounters/{$id}/complete";

        $this->as($this->doctor)->postJson($path, ['version' => 1, 'endedAt' => '2026-01-02T09:30:00Z'])->assertOk();
        $this->postJson($path, ['version' => 2])->assertConflict();

        $this->assertSame(1, OutboxEvent::query()->where('event_type', 'encounter.completed')->count());
    }
}
