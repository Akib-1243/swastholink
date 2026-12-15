<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
