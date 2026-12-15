<?php

declare(strict_types=1);

namespace Tests\Feature\Health;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

final class HealthPassportTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    private string $path;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
        $this->path = "/api/v1/patients/{$this->patient}/health-passport";
    }

    public function test_only_the_patient_makes_a_passport(): void
    {
        $this->as($this->patientUser)->getJson($this->path)->assertNotFound();
        $this->as($this->doctor)->postJson("{$this->path}/generate")->assertForbidden();
        $this->as($this->patientUser)->postJson("{$this->path}/generate", ['sections' => ['secrets']])->assertUnprocessable();
        $this->postJson("{$this->path}/generate", ['sections' => []])->assertUnprocessable();
        $this->postJson("{$this->path}/generate", ['sections' => ['allergies']])->assertOk()->assertJsonPath('outdated', false);
        $this->assertSame(['allergies'], array_keys($this->getJson($this->path)->assertOk()->json('sections')));
        $this->postJson("{$this->path}/generate")->assertOk()->assertJsonCount(5, 'sections');
        $this->assertDatabaseCount('health_passports', 1);
    }

    public function test_a_passport_keeps_its_choice_and_shows_corrections(): void
    {
        $content = ['substance' => 'Penicillin', 'clinicalStatus' => 'active'];
        $id = $this->enter('allergies', $content)->assertCreated()->json('id');
        $this->as($this->patientUser)->postJson("{$this->path}/generate")->assertOk()->assertJsonPath('sections.allergies.total', 1);

        $this->as($this->doctor)->postJson("/api/v1/allergies/{$id}/amendments", ['version' => 1, 'reasonCode' => 'status_change', 'clinicalStatus' => 'resolved'])->assertOk();
        $this->as($this->patientUser)->getJson($this->path)->assertOk()->assertJsonPath('outdated', true)
            ->assertJsonPath('sections.allergies.items.0.content.clinicalStatus', 'resolved');
        $this->postJson("{$this->path}/generate")->assertOk()->assertJsonPath('outdated', false)->assertJsonPath('sections.allergies.total', 0);

        $this->enter('allergies', ['substance' => 'Latex', 'clinicalStatus' => 'active'])->assertCreated();
        $this->as($this->patientUser)->getJson($this->path)->assertOk()->assertJsonPath('outdated', true)->assertJsonPath('sections.allergies.total', 0);
    }

    public function test_a_provider_sees_only_the_shared_part_of_a_passport(): void
    {
        $this->enter('allergies', ['substance' => 'Penicillin', 'clinicalStatus' => 'active'])->assertCreated();
        $this->enter('diagnoses', ['display' => 'Asthma', 'clinicalStatus' => 'active'])->assertCreated();
        $this->as($this->patientUser)->postJson("{$this->path}/generate")->assertOk();
        $this->grant([['recordKind' => 'allergy', 'action' => 'read']], ['recipientWorkspaceId' => $this->rivalWorkspace])->assertCreated();

        $this->as($this->rival)->getJson($this->path)->assertOk()->assertDontSee('Asthma')
            ->assertJsonPath('sections.allergies.complete', true)->assertJsonPath('sections.allergies.total', 1)
            ->assertJsonPath('sections.diagnoses', ['complete' => false, 'total' => 0, 'items' => []]);
    }
}
