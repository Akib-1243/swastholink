<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class ClinicalRecordAmendmentTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const PATH = '/api/v1/patient-records';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->grant([['recordKind' => 'observation', 'action' => 'read'], ['recordKind' => 'observation', 'action' => 'write']])->assertCreated();
    }

    public function test_the_server_decides_who_wrote_a_record_and_when(): void
    {
        $body = ['patientId' => $this->patient, 'workspaceId' => $this->workspace, 'recordKind' => 'observation', 'eventAt' => '2026-01-02T15:00:00+06:00'];
        $this->as($this->doctor)->postJson(self::PATH, [...$body, 'authoredBy' => $this->rival->id, 'sourceKind' => 'external'])->assertCreated()
            ->assertJson(['eventAt' => '2026-01-02T09:00:00Z', 'sourceKind' => 'clinician', 'author' => ['name' => 'Dr. Max Member'], 'status' => 'final', 'amendments' => []]);
        $this->postJson(self::PATH, $body)->assertConflict();
        $this->postJson(self::PATH, [...$body, 'eventAt' => now()->addHour()->toIso8601ZuluString()])->assertUnprocessable();
        $this->postJson(self::PATH, [...$body, 'eventAt' => '2026-01-02T15:00:00'])->assertUnprocessable();
        $this->postJson(self::PATH, [...$body, 'workspaceId' => $this->rivalWorkspace])->assertForbidden();
        $this->as($this->patientUser)->postJson(self::PATH, $body)->assertForbidden();
    }

    public function test_a_correction_keeps_what_was_written_before(): void
    {
        $id = $this->writeRecord()->assertCreated()->json('id');
        $path = self::PATH."/{$id}/amendments";
        $this->postJson($path, ['reasonCode' => 'wrong_time', 'eventAt' => '2026-01-01T08:00:00.000Z', 'version' => 1])->assertOk()
            ->assertJson(['eventAt' => '2026-01-01T08:00:00Z', 'status' => 'amended', 'version' => 2])
            ->assertJsonPath('amendments.0.previousEventAt', '2026-01-02T09:00:00Z')->assertJsonPath('amendments.0.previousStatus', 'final');
        $this->postJson($path, ['reasonCode' => 'wrong_time', 'eventAt' => '2026-01-01T07:00:00Z', 'version' => 1])->assertConflict();
        $this->postJson($path, ['reasonCode' => 'wrong_time', 'version' => 2])->assertUnprocessable();
        $this->as($this->patientUser)->postJson($path, ['reasonCode' => 'wrong_time', 'eventAt' => '2026-01-01T07:00:00Z', 'version' => 2])->assertForbidden();

        $this->as($this->doctor)->postJson($path, ['reasonCode' => 'duplicate', 'enteredInError' => true, 'version' => 2])->assertOk()
            ->assertJsonPath('status', 'entered_in_error')->assertJsonCount(2, 'amendments');
        $this->postJson($path, ['reasonCode' => 'wrong_time', 'eventAt' => '2026-01-01T07:00:00Z', 'version' => 3])->assertConflict();
    }

    public function test_opening_a_record_leaves_a_trace_except_for_the_patient(): void
    {
        $id = $this->writeRecord()->assertCreated()->json('id');
        $opened = fn (): int => AuditEvent::query()->where('action', 'clinical.record.access')->where('target_id', $id)->count();

        $this->as($this->patientUser)->getJson(self::PATH."/{$id}")->assertOk();
        $this->assertSame(0, $opened());
        $this->as($this->doctor)->getJson(self::PATH."/{$id}")->assertOk();
        $this->getJson(self::PATH)->assertOk();
        $this->assertSame(2, $opened());
    }

    public function test_lists_are_newest_first_and_can_be_filtered(): void
    {
        $older = $this->writeRecord(eventAt: '2026-01-01T09:00:00Z')->json('id');
        $newer = $this->writeRecord(eventAt: '2026-01-03T09:00:00Z')->json('id');
        $this->as($this->patientUser)->getJson(self::PATH)->assertOk()->assertJsonPath('data.0.id', $newer)->assertJsonPath('data.1.id', $older);
        $this->getJson(self::PATH.'?recordKind=diagnosis')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'?recordKind=secrets')->assertUnprocessable();
    }
}
