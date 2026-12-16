<?php

declare(strict_types=1);

namespace Tests\Feature\Patients;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** What the portal's profile page relies on. */
final class PatientProfileTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_patients_see_their_own_profile(): void
    {
        $this->as($this->patientUser)->getJson("/api/v1/patients/{$this->patient}")->assertOk()->assertExactJson([
            'id' => $this->patient,
            'displayName' => 'Pat Patient',
            'birthDate' => '1990-05-01',
            'administrativeGender' => 'female',
            'access' => 'self',
            'version' => 1,
        ]);
    }

    public function test_the_account_names_its_own_patient_profile(): void
    {
        $this->as($this->patientUser)->getJson('/api/v1/identity/participations')->assertOk()
            ->assertJsonFragment(['id' => $this->patient, 'kind' => 'patient', 'status' => 'active']);
    }

    public function test_another_patient_cannot_open_the_profile(): void
    {
        $this->as($this->rival)->postJson('/api/v1/patients', ['displayName' => 'Other Patient'])->assertCreated();
        $this->getJson("/api/v1/patients/{$this->patient}")->assertNotFound();
    }

    public function test_a_signed_out_visitor_cannot_open_the_profile(): void
    {
        $this->flushSession();
        $this->app->make('auth')->forgetGuards();
        $this->getJson("/api/v1/patients/{$this->patient}")->assertUnauthorized();
    }
}
