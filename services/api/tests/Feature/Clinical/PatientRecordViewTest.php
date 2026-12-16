<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** What the portal's health records pages rely on. */
final class PatientRecordViewTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const PATH = '/api/v1/patient-records';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->grant([
            ['recordKind' => 'observation', 'action' => 'read'],
            ['recordKind' => 'observation', 'action' => 'write'],
            ['recordKind' => 'diagnosis', 'action' => 'read'],
            ['recordKind' => 'diagnosis', 'action' => 'write'],
        ])->assertCreated();
    }

    public function test_patients_list_their_own_records_with_paging_and_kind_filter(): void
    {
        $oldest = $this->writeRecord('observation', '2026-01-01T09:00:00Z')->assertCreated()->json('id');
        $middle = $this->writeRecord('diagnosis', '2026-01-02T09:00:00Z')->assertCreated()->json('id');
        $newest = $this->writeRecord('observation', '2026-01-03T09:00:00Z')->assertCreated()->json('id');

        $this->as($this->patientUser)
            ->getJson(self::PATH."?patientId={$this->patient}&perPage=2&page=1")
            ->assertOk()
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('meta.perPage', 2)
            ->assertJsonPath('meta.page', 1)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $newest)
            ->assertJsonPath('data.1.id', $middle);

        $this->getJson(self::PATH."?patientId={$this->patient}&perPage=2&page=2")
            ->assertOk()
            ->assertJsonPath('meta.page', 2)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $oldest);

        $this->getJson(self::PATH."?patientId={$this->patient}&recordKind=diagnosis")
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $middle)
            ->assertJsonPath('data.0.recordKind', 'diagnosis');
    }

    public function test_patients_open_a_record_and_see_source_status_and_corrections(): void
    {
        $id = $this->writeRecord('observation', '2026-01-02T09:00:00Z')->assertCreated()->json('id');
        $amendPath = self::PATH."/{$id}/amendments";

        $this->as($this->doctor)->postJson($amendPath, [
            'reasonCode' => 'wrong_time',
            'eventAt' => '2026-01-01T08:00:00Z',
            'version' => 1,
        ])->assertOk();

        $this->postJson($amendPath, [
            'reasonCode' => 'duplicate',
            'enteredInError' => true,
            'version' => 2,
        ])->assertOk();

        $this->as($this->patientUser)->getJson(self::PATH."/{$id}")
            ->assertOk()
            ->assertJson([
                'id' => $id,
                'patientId' => $this->patient,
                'recordKind' => 'observation',
                'status' => 'entered_in_error',
                'sourceKind' => 'clinician',
                'source' => null,
                'eventAt' => '2026-01-01T08:00:00Z',
                'workspace' => ['id' => $this->workspace],
                'author' => ['name' => 'Dr. Max Member'],
                'version' => 3,
            ])
            ->assertJsonCount(2, 'amendments')
            ->assertJsonPath('amendments.0.reasonCode', 'wrong_time')
            ->assertJsonPath('amendments.0.previousEventAt', '2026-01-02T09:00:00Z')
            ->assertJsonPath('amendments.0.previousStatus', 'final')
            ->assertJsonPath('amendments.0.amendedBy', 'Dr. Max Member')
            ->assertJsonPath('amendments.1.reasonCode', 'duplicate')
            ->assertJsonPath('amendments.1.previousStatus', 'amended')
            ->assertJsonPath('amendments.1.amendedBy', 'Dr. Max Member');
    }

    public function test_another_patient_cannot_list_or_open_the_records(): void
    {
        $id = $this->writeRecord()->assertCreated()->json('id');

        $this->as($this->rival)->postJson('/api/v1/patients', ['displayName' => 'Other Patient'])->assertCreated();

        $this->getJson(self::PATH."?patientId={$this->patient}")
            ->assertOk()
            ->assertJsonPath('meta.total', 0)
            ->assertJsonCount(0, 'data');

        $this->getJson(self::PATH."/{$id}")->assertNotFound();
    }

    public function test_a_signed_out_visitor_cannot_list_or_open_records(): void
    {
        $id = $this->writeRecord()->assertCreated()->json('id');

        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->getJson(self::PATH)->assertUnauthorized();
        $this->getJson(self::PATH."/{$id}")->assertUnauthorized();
    }
}
