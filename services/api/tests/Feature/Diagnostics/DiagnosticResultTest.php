<?php

declare(strict_types=1);

namespace Tests\Feature\Diagnostics;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

final class DiagnosticResultTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    private const string PATH = '/api/v1/diagnostic-results';

    private string $observation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
        $this->observation = $this->measure('13.5');
    }

    private function measure(string $value): string
    {
        return $this->enter('observations', ['display' => 'Haemoglobin', 'valueKind' => 'numeric', 'value' => $value, 'unit' => 'g/dL'])->assertCreated()->json('id');
    }

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function report(array $changes = []): array
    {
        return ['title' => 'Blood count', 'reportStatus' => 'final', 'issuedAt' => '2026-01-02T12:00:00Z', 'observationIds' => [$this->observation], ...$changes];
    }

    public function test_a_result_is_recorded_with_its_values(): void
    {
        $result = $this->enter('diagnostic-results', $this->report())->assertCreated()
            ->assertJson(['title' => 'Blood count', 'conclusion' => null, 'reportStatus' => 'final', 'issuedAt' => '2026-01-02T12:00:00Z', 'observationIds' => [$this->observation]])
            ->assertJsonPath('record.recordKind', 'diagnostic_report')->assertJsonPath('record.source', null)
            ->assertJsonPath('results.0.content.value', '13.5');

        $this->enter('diagnostic-results', $this->report())->assertConflict();
        $this->as($this->patientUser)->getJson(self::PATH.'/'.$result->json('id'))->assertOk()->assertJsonPath('results.0.content.display', 'Haemoglobin');
        $this->getJson(self::PATH)->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.title', 'Blood count');
        $this->postJson(self::PATH, ['patientId' => $this->patient, 'workspaceId' => $this->workspace, 'eventAt' => '2026-01-02T09:00:00Z', ...$this->report()])->assertForbidden();
        $this->as($this->rival)->getJson(self::PATH.'/'.$result->json('id'))->assertNotFound();

        $this->as($this->patientUser)->getJson("/api/v1/patients/{$this->patient}/health-profile")->assertOk()->assertJsonPath('sections.reports.items.0.content.title', 'Blood count');
        $edges = $this->getJson("/api/v1/patients/{$this->patient}/health-graph")->assertOk()->json('edges');
        $this->assertContains('part_of_report', array_column($edges, 'type'));
    }

    public function test_wrong_input_is_refused(): void
    {
        foreach (['title' => '', 'reportStatus' => 'released', 'issuedAt' => 'yesterday', 'observationIds' => []] as $field => $value) {
            $this->enter('diagnostic-results', $this->report([$field => $value]))->assertUnprocessable()->assertJsonValidationErrors($field);
        }
        $this->enter('diagnostic-results', $this->report(['observationIds' => [$this->observation, strtoupper($this->observation)]]))->assertUnprocessable();

        // A value that was entered in error, or that does not exist, cannot be part of a result.
        $this->as($this->doctor)->postJson("/api/v1/observations/{$this->observation}/amendments", ['version' => 1, 'reasonCode' => 'incorrect_entry', 'enteredInError' => true])->assertOk();
        $this->enter('diagnostic-results', $this->report())->assertUnprocessable()->assertJsonValidationErrors('observationIds');
        $this->enter('diagnostic-results', $this->report(['observationIds' => ['0198c0de-0000-7000-8000-000000000001']]))->assertUnprocessable();
        $this->assertDatabaseCount('diagnostic_reports', 0);
    }

    public function test_a_correction_keeps_what_it_replaced(): void
    {
        $id = $this->enter('diagnostic-results', $this->report(['reportStatus' => 'preliminary']))->assertCreated()->json('id');
        $second = $this->measure('14.1');
        $this->postJson(self::PATH."/{$id}/amendments", ['version' => 1, 'reasonCode' => 'additional_information', 'reportStatus' => 'final', 'conclusion' => 'Normal.', 'observationIds' => [$second]])
            ->assertOk()->assertJson(['reportStatus' => 'final', 'conclusion' => 'Normal.', 'observationIds' => [$second], 'title' => 'Blood count'])
            ->assertJsonPath('record.amendments.0.previousContent.observationIds', [$this->observation])
            ->assertJsonPath('record.amendments.0.previousContent.reportStatus', 'preliminary');
        $this->postJson(self::PATH."/{$id}/amendments", ['version' => 1, 'reasonCode' => 'incorrect_entry', 'title' => 'Other'])->assertConflict();
        $this->as($this->patientUser)->postJson(self::PATH."/{$id}/amendments", ['version' => 2, 'reasonCode' => 'incorrect_entry', 'title' => 'Other'])->assertForbidden();
    }

    public function test_the_values_need_their_own_consent(): void
    {
        $id = $this->enter('diagnostic-results', $this->report())->assertCreated()->json('id');
        $this->grant([['recordKind' => 'diagnostic_report', 'action' => 'read']], ['recipientWorkspaceId' => $this->rivalWorkspace])->assertCreated();
        $this->as($this->rival)->getJson(self::PATH."/{$id}")->assertOk()->assertJsonPath('observationIds', [$this->observation])->assertJsonPath('results', []);
    }
}
