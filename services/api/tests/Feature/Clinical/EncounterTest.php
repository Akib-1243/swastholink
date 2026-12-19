<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

final class EncounterTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
    }

    public function test_a_visit_is_started_and_completed_once(): void
    {
        $id = $this->enter('encounters', ['encounterType' => 'outpatient'])->assertCreated()
            ->assertJson(['status' => 'in_progress', 'endedAt' => null, 'record' => ['recordKind' => 'encounter', 'eventAt' => '2026-01-02T09:00:00Z', 'version' => 1]])->json('id');
        $path = "/api/v1/encounters/{$id}/complete";
        $this->postJson($path, ['version' => 1, 'endedAt' => '2026-01-02T08:00:00Z'])->assertUnprocessable();
        $this->postJson($path, ['version' => 9, 'endedAt' => '2026-01-02T09:30:00Z'])->assertConflict();
        $this->as($this->patientUser)->postJson($path, ['version' => 1])->assertForbidden();

        $this->as($this->doctor)->postJson($path, ['version' => 1, 'endedAt' => '2026-01-02T09:30:00Z'])->assertOk()
            ->assertJson(['status' => 'completed', 'endedAt' => '2026-01-02T09:30:00Z', 'record' => ['status' => 'final', 'version' => 2]]);
        $this->postJson($path, ['version' => 2])->assertConflict();
        $this->assertDatabaseHas('audit_events', ['action' => 'clinical.encounter.complete']);
    }

    public function test_a_linked_visit_is_persisted_and_an_authorized_retry_returns_the_same_encounter(): void
    {
        $appointmentId = $this->appointment();

        $created = $this->startLinkedEncounter($appointmentId)->assertCreated()
            ->assertJsonPath('appointmentId', $appointmentId)
            ->assertJsonPath('record.patientId', $this->patient)
            ->assertJsonPath('record.workspace.id', $this->workspace);
        $encounterId = $created->json('id');
        $recordId = $created->json('record.id');

        $this->assertDatabaseHas('encounters', ['id' => $encounterId, 'appointment_id' => $appointmentId]);
        $this->assertDatabaseHas('patient_records', [
            'id' => $recordId,
            'patient_id' => $this->patient,
            'workspace_id' => $this->workspace,
            'authored_by' => $this->doctor->id,
        ]);

        DB::table('appointments')->where('id', $appointmentId)->update(['status' => 'completed']);
        $this->startLinkedEncounter($appointmentId)->assertOk()
            ->assertJsonPath('id', $encounterId)
            ->assertJsonPath('appointmentId', $appointmentId);
        $this->assertDatabaseCount('encounters', 1);
        $this->assertDatabaseCount('patient_records', 1);
    }

    public function test_linked_visit_creation_accepts_confirmed_and_checked_in_appointments_only(): void
    {
        foreach (['confirmed', 'checked_in'] as $status) {
            $appointmentId = $this->appointment($status);

            $this->startLinkedEncounter($appointmentId)->assertCreated()
                ->assertJsonPath('appointmentId', $appointmentId);
        }

        $pending = $this->appointment('pending');
        $this->startLinkedEncounter($pending)->assertConflict();
        $this->assertDatabaseCount('encounters', 2);
    }

    public function test_a_provider_from_another_workspace_cannot_start_the_appointment_visit(): void
    {
        $appointmentId = $this->appointment();

        $this->as($this->rival)->postJson('/api/v1/encounters', [
            'appointmentId' => $appointmentId,
            'eventAt' => now()->toIso8601ZuluString(),
            'encounterType' => 'outpatient',
        ])->assertNotFound();

        $this->assertDatabaseCount('encounters', 0);
        $this->assertDatabaseCount('patient_records', 0);
    }

    public function test_a_linked_request_cannot_supply_a_patient_or_workspace(): void
    {
        $appointmentId = $this->appointment();

        $this->as($this->doctor)->postJson('/api/v1/encounters', [
            'appointmentId' => $appointmentId,
            'patientId' => (string) Str::uuid(),
            'workspaceId' => $this->rivalWorkspace,
            'eventAt' => now()->toIso8601ZuluString(),
            'encounterType' => 'outpatient',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['patientId', 'workspaceId']);

        $this->assertDatabaseCount('encounters', 0);
        $this->assertDatabaseCount('patient_records', 0);
    }

    public function test_read_only_consent_does_not_authorize_starting_an_encounter(): void
    {
        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $this->grant([['recordKind' => 'encounter', 'action' => 'read']])->assertCreated();
        $appointmentId = $this->appointment();

        $this->startLinkedEncounter($appointmentId)->assertForbidden();
        $this->assertDatabaseCount('encounters', 0);
        $this->assertDatabaseCount('patient_records', 0);
    }

    public function test_revoked_consent_blocks_retry_before_returning_the_existing_encounter(): void
    {
        $appointmentId = $this->appointment();
        $encounterId = $this->startLinkedEncounter($appointmentId)->assertCreated()->json('id');

        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $this->startLinkedEncounter($appointmentId)->assertForbidden();

        $this->assertDatabaseHas('encounters', ['id' => $encounterId, 'appointment_id' => $appointmentId]);
        $this->assertDatabaseCount('encounters', 1);
        $this->assertDatabaseCount('patient_records', 1);
    }

    public function test_a_correction_cannot_make_a_visit_end_before_it_starts(): void
    {
        $encounter = $this->enter('encounters', ['encounterType' => 'outpatient'])->assertCreated();
        $path = '/api/v1/encounters/'.$encounter->json('id');
        $this->postJson("{$path}/amendments", ['version' => 1, 'reasonCode' => 'wrong_time', 'endedAt' => '2026-01-02T10:00:00Z'])->assertUnprocessable();
        $this->postJson("{$path}/complete", ['version' => 1, 'endedAt' => '2026-01-02T09:30:00Z'])->assertOk();

        $this->postJson("{$path}/amendments", ['version' => 2, 'reasonCode' => 'wrong_time', 'eventAt' => '2026-01-02T10:00:00Z'])->assertUnprocessable();
        // Not through the general records endpoint either.
        $this->postJson('/api/v1/patient-records/'.$encounter->json('record.id').'/amendments',
            ['version' => 2, 'reasonCode' => 'wrong_time', 'eventAt' => '2026-01-02T10:00:00Z'])->assertConflict();
        $this->postJson("{$path}/amendments", ['version' => 2, 'reasonCode' => 'wrong_time', 'eventAt' => '2026-01-02T10:00:00Z', 'endedAt' => '2026-01-02T10:30:00Z'])->assertOk()
            ->assertJson(['endedAt' => '2026-01-02T10:30:00Z', 'record' => ['eventAt' => '2026-01-02T10:00:00Z', 'status' => 'amended']])
            ->assertJsonPath('record.amendments.0.previousContent.endedAt', '2026-01-02T09:30:00Z');
    }

    public function test_the_facility_must_belong_to_the_same_organization(): void
    {
        $own = Workspace::query()->findOrFail($this->workspace)->organization_id;
        $other = Organization::query()->create(['name' => 'Other Clinic', 'slug' => 'other-clinic'])->id;
        $facility = function (string $organizationId, string $slug): string {
            $organization = HealthcareOrganization::query()->firstWhere('organization_id', $organizationId)
                ?? HealthcareOrganization::query()->forceCreate(['organization_id' => $organizationId, 'organization_type' => 'clinic']);

            return HealthcareFacility::query()->create(['healthcare_organization_id' => $organization->id, 'name' => $slug, 'slug' => $slug])->id;
        };

        $this->enter('encounters', ['encounterType' => 'outpatient', 'facilityId' => $facility($other, 'other-branch')])->assertUnprocessable()->assertJsonValidationErrors('facilityId');
        $this->enter('encounters', ['encounterType' => 'outpatient', 'facilityId' => $facility($own, 'own-branch')])->assertCreated();
    }

    private function startLinkedEncounter(string $appointmentId): TestResponse
    {
        return $this->as($this->doctor)->postJson('/api/v1/encounters', [
            'appointmentId' => $appointmentId,
            'eventAt' => now()->toIso8601ZuluString(),
            'encounterType' => 'outpatient',
        ]);
    }

    private function appointment(string $status = 'confirmed'): string
    {
        $now = now();
        $startsAt = $now->copy()->subMinutes(30 + (int) DB::table('schedules')->count());
        $scheduleId = (string) Str::uuid();
        $appointmentId = (string) Str::uuid();

        DB::table('schedules')->insert([
            'id' => $scheduleId,
            'workspace_id' => $this->workspace,
            'professional_id' => $this->doctorId,
            'starts_at' => $startsAt,
            'available' => false,
            'version' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('appointments')->insert([
            'id' => $appointmentId,
            'workspace_id' => $this->workspace,
            'professional_id' => $this->doctorId,
            'patient_id' => $this->patient,
            'schedule_id' => $scheduleId,
            'status' => $status,
            'starts_at' => $startsAt,
            'version' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return $appointmentId;
    }
}
