<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Outbox producer for prescriptions (Slice 8): a new prescription writes one prescription.signed event; refusals write none. */
final class PrescriptionOutboxTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const string PATH = '/api/v1/prescriptions';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->grant([
            ['action' => 'read', 'recordKind' => 'prescription'],
            ['action' => 'write', 'recordKind' => 'prescription'],
        ])->assertCreated();
    }

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function body(array $changes = []): array
    {
        return ['patientId' => $this->patient, 'workspaceId' => $this->workspace,
            'eventAt' => '2026-01-02T09:00:00Z', 'medication' => 'Synthetic item', 'instructions' => 'Fixture', ...$changes];
    }

    public function test_a_new_prescription_writes_one_signed_event(): void
    {
        $id = $this->as($this->doctor)->postJson(self::PATH, $this->body())
            ->assertCreated()->assertJsonPath('medication', 'Synthetic item')->json('id');

        $events = OutboxEvent::query()->where('event_type', 'prescription.signed')->get();
        $this->assertCount(1, $events);
        $event = $events->first();
        $this->assertSame('prescription', $event->subject_type);
        $this->assertSame($id, $event->subject_id);
        $this->assertSame(['prescriptionId' => $id], $event->payload);
        $this->assertNull($event->processed_at);
        $this->assertSame(0, $event->attempts);
    }

    public function test_a_second_prescription_writes_its_own_event_and_an_amendment_writes_none(): void
    {
        $first = $this->as($this->doctor)->postJson(self::PATH, $this->body())->assertCreated()->json('id');
        $second = $this->as($this->doctor)->postJson(self::PATH, $this->body(['medication' => 'Other item']))
            ->assertCreated()->json('id');

        $this->as($this->doctor)->postJson(self::PATH."/{$first}/amendments", ['version' => 1, 'reasonCode' => 'incorrect_entry', 'instructions' => 'Correction'])
            ->assertOk();

        $events = OutboxEvent::query()->where('event_type', 'prescription.signed')->orderBy('created_at')->get();
        $this->assertCount(2, $events);
        $this->assertEqualsCanonicalizing([$first, $second], $events->pluck('subject_id')->all());
    }

    public function test_a_refused_prescription_writes_no_event(): void
    {
        $this->as($this->patientUser)->postJson(self::PATH, $this->body())->assertForbidden();
        $this->as($this->doctor)->postJson(self::PATH, $this->body(['workspaceId' => $this->rivalWorkspace]))->assertForbidden();

        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'prescription.signed')->count());
    }
}
