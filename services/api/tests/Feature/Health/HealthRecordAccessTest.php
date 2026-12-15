<?php

declare(strict_types=1);

namespace Tests\Feature\Health;

use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

/** Profile, timeline and graph: the same records, shown in different ways. */
final class HealthRecordAccessTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
    }

    private function url(string $view): string
    {
        return "/api/v1/patients/{$this->patient}/{$view}";
    }

    /**
     * @return array<string, array{string}>
     */
    public static function views(): array
    {
        return ['profile' => ['health-profile'], 'timeline' => ['health-timeline'], 'graph' => ['health-graph'], 'passport' => ['health-passport']];
    }

    #[DataProvider('views')]
    public function test_a_view_opens_only_for_the_patient_and_with_consent(string $view): void
    {
        $this->as($this->patientUser)->postJson($this->url('health-passport/generate'))->assertOk();
        $this->as($this->patientUser)->getJson($this->url($view))->assertOk();
        $this->as($this->doctor)->getJson($this->url($view))->assertOk();
        $this->as($this->rival)->getJson($this->url($view))->assertNotFound();

        // Connected, but without consent.
        $this->connect();
        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $this->as($this->doctor)->getJson($this->url($view))->assertForbidden();
    }

    public function test_the_profile_shows_what_matters_today(): void
    {
        $this->enter('allergies', ['substance' => 'Penicillin', 'clinicalStatus' => 'active'])->assertCreated();
        $this->enter('allergies', ['substance' => 'Dust', 'clinicalStatus' => 'resolved'])->assertCreated();
        $this->enter('diagnoses', ['display' => 'Asthma', 'clinicalStatus' => 'active'])->assertCreated();
        $temperature = ['display' => 'Body temperature', 'valueKind' => 'numeric'];
        $this->enter('observations', [...$temperature, 'value' => '37.5'], '2026-01-03T09:00:00Z')->assertCreated();
        $this->enter('observations', [...$temperature, 'value' => '39.1'], '2026-01-01T09:00:00Z')->assertCreated();
        $wrong = $this->enter('observations', [...$temperature, 'value' => '99'], '2026-01-04T09:00:00Z')->json('id');
        $this->postJson("/api/v1/observations/{$wrong}/amendments", ['version' => 1, 'reasonCode' => 'incorrect_entry', 'enteredInError' => true])->assertOk();
        $this->enter('observations', ['display' => 'Pulse', 'valueKind' => 'numeric', 'value' => '70'])->assertCreated();
        $this->writeRecord('encounter')->assertCreated();

        $this->as($this->patientUser)->getJson($this->url('health-profile'))->assertOk()
            ->assertJson(['patient' => ['displayName' => 'Pat Patient', 'access' => 'self']])
            ->assertJsonPath('sections.allergies.total', 1)->assertJsonPath('sections.allergies.items.0.content.substance', 'Penicillin')
            ->assertJsonPath('sections.diagnoses.items.0.content.display', 'Asthma')
            ->assertJsonPath('sections.observations.total', 2)->assertJsonPath('sections.observations.items.0.content.value', '37.5')
            ->assertJsonPath('sections.encounters', ['complete' => true, 'total' => 0, 'items' => []]);
    }

    public function test_the_profile_tells_a_provider_what_is_not_shared(): void
    {
        $allergy = $this->enter('allergies', ['substance' => 'Penicillin', 'clinicalStatus' => 'active'])->json('record.id');
        $this->enter('allergies', ['substance' => 'Latex', 'clinicalStatus' => 'active'])->assertCreated();
        $this->enter('diagnoses', ['display' => 'Asthma', 'clinicalStatus' => 'active'])->assertCreated();
        $this->grant([['recordKind' => 'observation', 'action' => 'read'], ['recordId' => $allergy, 'action' => 'read']],
            ['recipientWorkspaceId' => '', 'recipientProfessionalId' => $this->rivalId])->assertCreated();

        $this->as($this->rival)->getJson($this->url('health-profile'))->assertOk()
            ->assertJsonPath('sections.observations', ['complete' => true, 'total' => 0, 'items' => []])
            ->assertJsonPath('sections.diagnoses', ['complete' => false, 'total' => 0, 'items' => []])
            ->assertJsonPath('sections.allergies.complete', false)->assertJsonPath('sections.allergies.total', 1)
            ->assertJsonPath('sections.allergies.items.0.content.substance', 'Penicillin');
        $this->getJson($this->url('health-timeline'))->assertOk()->assertJsonPath('meta.total', 1);
    }

    public function test_the_timeline_is_ordered_by_when_it_happened(): void
    {
        $this->enter('clinical-notes', ['body' => 'Second.'], '2026-01-03T09:00:00Z')->assertCreated();
        $this->enter('diagnoses', ['display' => 'Asthma', 'clinicalStatus' => 'active'], '2026-01-01T09:00:00Z')->assertCreated();
        $this->enter('encounters', ['encounterType' => 'outpatient'], '2026-01-05T09:00:00Z')->assertCreated();

        $timeline = $this->as($this->patientUser)->getJson($this->url('health-timeline'))->assertOk()->assertJsonPath('data.1.content.body', 'Second.');
        $this->assertSame(['encounter', 'clinical_note', 'diagnosis'], array_column(array_column($timeline->json('data'), 'record'), 'recordKind'));
        $this->getJson($this->url('health-timeline').'?from=2026-01-02T00:00:00Z&to=2026-01-04T00:00:00Z')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson($this->url('health-timeline').'?recordKind=diagnosis')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson($this->url('health-timeline').'?from=2026-01-04T00:00:00Z&to=2026-01-02T00:00:00Z')->assertUnprocessable();

        $this->as($this->doctor)->getJson($this->url('health-timeline'))->assertOk();
        $this->assertSame(3, AuditEvent::query()->where('action', 'clinical.record.access')->count());
    }

    public function test_the_graph_draws_only_written_links(): void
    {
        $visit = $this->enter('encounters', ['encounterType' => 'outpatient'])->assertCreated();
        $note = $this->enter('clinical-notes', ['body' => 'Private words.', 'encounterId' => $visit->json('id')])->json('record.id');
        $this->enter('allergies', ['substance' => 'Penicillin', 'clinicalStatus' => 'active'])->assertCreated();

        $graph = $this->as($this->patientUser)->getJson($this->url('health-graph'))->assertOk()->assertDontSee('Private words.');
        $this->assertEqualsCanonicalizing(['encounter', 'clinical_note', 'allergy', 'patient', 'workspace', 'professional'], array_column($graph->json('nodes'), 'type'));
        $links = array_values(array_filter($graph->json('edges'), fn (array $edge): bool => $edge['type'] === 'during_encounter'));
        $this->assertSame([['from' => "record:{$note}", 'to' => 'record:'.$visit->json('record.id'), 'type' => 'during_encounter']], $links);

        // Someone who may read notes but not visits sees no link to the visit.
        $this->grant([['recordKind' => 'clinical_note', 'action' => 'read']], ['recipientWorkspaceId' => $this->rivalWorkspace])->assertCreated();
        $graph = $this->as($this->rival)->getJson($this->url('health-graph'))->assertOk();
        $this->assertNotContains('during_encounter', array_column($graph->json('edges'), 'type'));
    }
}
