<?php

declare(strict_types=1);

namespace Tests\Feature\Connect;

use App\Modules\HealthcareNetwork\PatientConnections\Models\Connection;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class ConnectionTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const PATH = '/api/v1/patient-connections';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_patients_edit_only_their_own_profile(): void
    {
        $path = "/api/v1/patients/{$this->patient}";
        $this->as($this->patientUser)->postJson('/api/v1/patients', ['displayName' => 'Again'])->assertConflict();
        $this->patchJson($path, ['displayName' => 'Pat New', 'version' => 1])->assertOk()
            ->assertJson(['displayName' => 'Pat New', 'birthDate' => '1990-05-01', 'access' => 'self', 'version' => 2]);
        $this->patchJson($path, ['displayName' => 'Stale', 'version' => 1])->assertConflict();

        $this->as($this->doctor)->getJson($path)->assertNotFound();
        $this->getJson('/api/v1/patients')->assertOk()->assertJsonPath('meta.total', 0);
        $this->connect();
        $this->patchJson($path, ['displayName' => 'Mine', 'version' => 2])->assertForbidden();
    }

    public function test_a_connection_shares_the_name_and_nothing_else(): void
    {
        $this->connect();
        $this->grant([['recordKind' => 'observation', 'action' => 'write']], ['recipientWorkspaceId' => $this->rivalWorkspace])->assertCreated();

        $this->as($this->doctor)->getJson("/api/v1/patients/{$this->patient}")->assertOk()
            ->assertJson(['displayName' => 'Pat Patient', 'birthDate' => null, 'administrativeGender' => null, 'access' => 'connected']);
        $this->getJson('/api/v1/patient-records')->assertOk()->assertJsonPath('meta.total', 0);
        $this->writeRecord()->assertForbidden();
        $this->as($this->rival)->getJson("/api/v1/patients/{$this->patient}")->assertOk()->assertJson(['birthDate' => '1990-05-01', 'access' => 'consented']);
    }

    public function test_only_the_other_side_answers_a_request(): void
    {
        $body = ['patientId' => $this->patient, 'workspaceId' => $this->workspace];
        $id = $this->as($this->patientUser)->postJson(self::PATH, $body)->assertCreated()->assertJson(['status' => 'requested', 'requestedBy' => 'patient'])->json('id');
        $this->postJson(self::PATH, $body)->assertConflict();
        $this->postJson(self::PATH."/{$id}/accept")->assertForbidden();
        $this->as($this->rival)->postJson(self::PATH."/{$id}/accept")->assertNotFound();
        // A member without a licence does not act for the provider.
        $this->as($this->owner)->postJson(self::PATH."/{$id}/accept")->assertNotFound();

        $this->as($this->doctor)->postJson(self::PATH."/{$id}/accept")->assertOk()->assertJsonPath('status', 'accepted');
        $this->postJson(self::PATH."/{$id}/reject")->assertConflict();
        $this->as($this->patientUser)->postJson(self::PATH."/{$id}/disconnect")->assertOk()->assertJsonPath('status', 'ended');
        $this->postJson(self::PATH."/{$id}/disconnect")->assertConflict();
        $this->as($this->doctor)->getJson("/api/v1/patients/{$this->patient}")->assertNotFound();
        $this->getJson(self::PATH."/{$id}")->assertOk()->assertJsonPath('patient.displayName', null);
        $this->as($this->patientUser)->postJson(self::PATH, $body)->assertCreated();
    }

    public function test_a_provider_learns_the_name_only_after_the_patient_accepts(): void
    {
        $body = ['patientId' => $this->patient, 'professionalId' => $this->rivalId];
        $this->as($this->doctor)->postJson(self::PATH, $body)->assertForbidden();
        $this->as($this->rival)->postJson(self::PATH, [...$body, 'patientId' => fake()->uuid()])->assertNotFound();
        $id = $this->postJson(self::PATH, $body)->assertCreated()->assertJsonPath('patient.displayName', null)->json('id');
        $this->postJson(self::PATH."/{$id}/accept")->assertForbidden();

        $this->as($this->patientUser)->postJson(self::PATH."/{$id}/accept")->assertOk();
        $this->as($this->rival)->getJson(self::PATH."/{$id}")->assertOk()->assertJsonPath('patient.displayName', 'Pat Patient');
    }

    public function test_requests_need_an_approved_provider(): void
    {
        ProfessionalCredential::query()->where('professional_id', $this->rivalId)->update(['expires_on' => today()->subDay()]);
        $this->as($this->patientUser);
        foreach ([['professionalId' => $this->rivalId], ['workspaceId' => $this->rivalWorkspace], [],
            ['professionalId' => $this->doctorId, 'workspaceId' => $this->workspace]] as $target) {
            $this->postJson(self::PATH, ['patientId' => $this->patient, ...$target])->assertUnprocessable();
        }
        $this->assertSame(0, Connection::query()->count());
    }
}
