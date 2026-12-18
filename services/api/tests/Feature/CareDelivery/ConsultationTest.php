<?php

declare(strict_types=1);

namespace Tests\Feature\CareDelivery;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

final class ConsultationTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    private string $consultation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
        $started = $this->startConsultation($this->patient, 'in_person');
        $this->consultation = $started['id'];
        $this->postJson("/api/v1/consultations/{$this->consultation}/complete", ['version' => $started['version']])
            ->assertOk()->assertJsonPath('status', 'completed');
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
        $stranger = User::factory()->create(['name' => 'Otto Other']);
        $other = $this->as($stranger)->postJson('/api/v1/patients',
            ['displayName' => 'Otto Other', 'birthDate' => '1988-01-01', 'administrativeGender' => 'male'])->assertCreated()->json('id');
        $this->postJson('/api/v1/consents', [
            ...$this->consentBody([['recordKind' => 'encounter', 'action' => 'read'], ['recordKind' => 'encounter', 'action' => 'write']]),
            'patientId' => $other,
            'confirmed' => true,
        ])->assertCreated();
        $otherConsultation = $this->startConsultation($other, 'video')['id'];

        $this->as($this->patientUser)->getJson('/api/v1/consultations')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $this->consultation);
        $this->getJson("/api/v1/consultations/{$otherConsultation}")->assertNotFound();
    }

    public function test_a_stranger_cannot_read_a_consultation(): void
    {
        $this->as($this->rival)->getJson("/api/v1/consultations/{$this->consultation}")->assertNotFound();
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

    public function test_a_professional_can_read_the_consultation_until_consent_is_revoked(): void
    {
        $this->as($this->doctor)->getJson("/api/v1/consultations/{$this->consultation}")->assertOk();
        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $this->as($this->doctor)->getJson("/api/v1/consultations/{$this->consultation}")->assertNotFound();
    }

    public function test_a_signed_in_user_without_consent_has_an_empty_list(): void
    {
        $unrelated = User::factory()->create(['name' => 'Una Unrelated']);
        $this->as($unrelated)->getJson('/api/v1/consultations')->assertOk()->assertJsonCount(0, 'data');
    }

    /** @return array{id: string, version: int} */
    private function startConsultation(string $patientId, string $modality): array
    {
        $encounter = $this->enter('encounters', ['encounterType' => 'outpatient', 'patientId' => $patientId])->assertCreated()->json('id');

        $response = $this->postJson('/api/v1/consultations', ['encounterId' => $encounter, 'modality' => $modality])
            ->assertCreated()->assertJsonPath('encounterId', $encounter)->assertJsonPath('status', 'in_progress');

        return ['id' => $response->json('id'), 'version' => $response->json('version')];
    }
}
