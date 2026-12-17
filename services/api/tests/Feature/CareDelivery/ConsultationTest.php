<?php

declare(strict_types=1);

namespace Tests\Feature\CareDelivery;

use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

final class ConsultationTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
        $this->seedConsultation();
    }

    public function test_a_patient_sees_only_their_own_consultations(): void
    {
        $this->as($this->patientUser)->getJson('/api/v1/consultations')
            ->assertOk()
            ->assertJsonPath('data.0.patientId', $this->patient)
            ->assertJsonPath('data.0.modality', 'in_person')
            ->assertJsonPath('data.0.status', 'completed');
    }

    public function test_a_patient_cannot_see_another_patients_consultation(): void
    {
        $stranger = \App\Modules\Platform\Identity\Models\User::factory()->create(['name' => 'Otto Other']);
        $other = $this->as($stranger)->postJson('/api/v1/patients',
            ['displayName' => 'Otto Other', 'birthDate' => '1988-01-01', 'administrativeGender' => 'male'])->assertCreated()->json('id');
        $this->consultationFor($other);

        $this->as($this->patientUser)->getJson('/api/v1/consultations')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_a_stranger_cannot_read_a_consultation(): void
    {
        $id = $this->consultationId();
        $this->as($this->rival)->getJson("/api/v1/consultations/{$id}")->assertNotFound();
    }

    public function test_the_list_may_be_filtered_by_status(): void
    {
        $this->as($this->patientUser)->getJson('/api/v1/consultations?status=in_progress')
            ->assertOk()->assertJsonCount(0, 'data');
        $this->as($this->patientUser)->getJson('/api/v1/consultations?status=completed')
            ->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_an_unknown_status_is_rejected(): void
    {
        $this->as($this->patientUser)->getJson('/api/v1/consultations?status=elsewhere')
            ->assertUnprocessable()->assertJsonValidationErrors('status');
    }

    public function test_the_professional_who_ran_it_sees_it_too(): void
    {
        $this->as($this->doctor)->getJson('/api/v1/consultations')
            ->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_a_signed_in_user_without_a_care_relationship_is_refused(): void
    {
        $unrelated = \App\Modules\Platform\Identity\Models\User::factory()->create(['name' => 'Una Unrelated']);
        $this->as($unrelated)->getJson('/api/v1/consultations')->assertOk()->assertJsonCount(0, 'data');
    }

    private function consultationId(): string
    {
        return $this->as($this->patientUser)->getJson('/api/v1/consultations')->assertOk()->json('data.0.id');
    }

    private function consultationFor(string $patientId): void
    {
        $record = PatientRecord::query()->create([
            'patient_id' => $patientId,
            'workspace_id' => $this->workspace,
            'record_kind' => 'encounter',
            'authored_by' => $this->doctor->id,
            'source_kind' => 'manual',
            'event_at' => now(),
            'recorded_at' => now(),
            'status' => 'final',
        ]);
        $encounter = new Encounter(['encounter_type' => 'outpatient']);
        $encounter->record_id = $record->id;
        $encounter->save();

        \App\Modules\CareDelivery\Consultations\Models\Consultation::query()->create([
            'encounter_id' => $encounter->id,
            'modality' => 'video',
            'status' => 'in_progress',
        ]);
    }

    private function seedConsultation(): void
    {
        $encounterId = $this->enter('encounters', ['encounterType' => 'outpatient'])->assertCreated()->json('id');

        \App\Modules\CareDelivery\Consultations\Models\Consultation::query()->create([
            'encounter_id' => $encounterId,
            'modality' => 'in_person',
            'status' => 'completed',
        ]);
    }
}
