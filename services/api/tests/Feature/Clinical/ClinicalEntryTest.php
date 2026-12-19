<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

/** The rules every kind of clinical entry shares. */
final class ClinicalEntryTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
    }

    /**
     * @return array<string, array{string, string, array<string, mixed>, array<string, mixed>}>
     */
    public static function entries(): array
    {
        return [
            'encounter' => ['encounters', 'encounter', ['encounterType' => 'outpatient'], ['encounterType' => 'emergency']],
            'note' => ['clinical-notes', 'clinical_note', ['body' => 'Synthetic note.'], ['body' => 'Corrected synthetic note.']],
            'diagnosis' => ['diagnoses', 'diagnosis', ['display' => 'Seasonal allergy', 'clinicalStatus' => 'active'], ['clinicalStatus' => 'resolved']],
            'allergy' => ['allergies', 'allergy', ['substance' => 'Penicillin', 'clinicalStatus' => 'active'], ['criticality' => 'high']],
            'observation' => ['observations', 'observation', ['display' => 'Body temperature', 'valueKind' => 'numeric', 'value' => '37.2', 'unit' => '°C', 'unitCode' => 'Cel'], ['valueKind' => 'numeric', 'value' => '38.2']],
            'condition' => ['clinical/conditions', 'condition', ['display' => 'Asthma', 'clinicalStatus' => 'active'], ['clinicalStatus' => 'resolved']],
            'procedure' => ['clinical/procedures', 'procedure', ['display' => 'Appendectomy', 'performedAt' => '2026-01-02T09:00:00Z', 'status' => 'completed'], ['status' => 'stopped']],
            'immunization' => ['clinical/immunizations', 'immunization', ['display' => 'Influenza vaccine', 'vaccineCodeSystem' => 'cvx', 'vaccineCode' => '140', 'administeredAt' => '2026-01-02T09:00:00Z', 'status' => 'completed'], ['status' => 'not_done']],
            'care_plan' => ['clinical/care-plans', 'care_plan', ['title' => 'Diabetes management plan', 'goalText' => 'Synthetic plan goal.', 'startsOn' => '2026-01-01', 'endsOn' => '2026-06-30'], ['goalText' => 'Corrected synthetic plan goal.']],
        ];
    }

    /**
     * @param  array<string, mixed>  $content
     * @param  array<string, mixed>  $correction
     */
    #[DataProvider('entries')]
    public function test_an_entry_is_written_read_and_corrected(string $path, string $kind, array $content, array $correction): void
    {
        $entry = $this->enter($path, $content)->assertCreated()->assertJson($content)
            ->assertJson(['record' => ['recordKind' => $kind, 'hasContent' => true, 'status' => 'final', 'author' => ['name' => 'Dr. Max Member']]]);
        $url = "/api/v1/{$path}/".$entry->json('id');
        $this->enter($path, $content)->assertConflict();
        $this->as($this->patientUser)->getJson($url)->assertOk()->assertJson($content);
        $this->getJson("/api/v1/{$path}?patientId={$this->patient}")->assertOk()->assertJsonPath('meta.total', 1);

        $body = ['version' => 1, 'reasonCode' => 'incorrect_entry'];
        $this->postJson("{$url}/amendments", [...$body, ...$correction])->assertForbidden();
        $this->as($this->doctor)->postJson("{$url}/amendments", $body)->assertUnprocessable();
        $this->postJson("{$url}/amendments", [...$body, ...$correction, 'enteredInError' => true])->assertUnprocessable();
        $this->postJson("{$url}/amendments", [...$body, ...$correction])->assertOk()->assertJson($correction)
            ->assertJson(['record' => ['status' => 'amended', 'version' => 2, 'amendments' => [['previousContent' => $content, 'previousStatus' => 'final']]]]);
        $this->postJson("{$url}/amendments", [...$body, ...$correction])->assertConflict();
        $this->postJson("{$url}/amendments", ['version' => 2, 'reasonCode' => 'duplicate', 'enteredInError' => true])->assertOk()
            ->assertJson($correction)->assertJsonPath('record.status', 'entered_in_error')->assertJsonCount(2, 'record.amendments');
    }

    /**
     * @param  array<string, mixed>  $content
     */
    #[DataProvider('entries')]
    public function test_only_consent_opens_an_entry(string $path, string $kind, array $content, array $correction): void
    {
        $url = "/api/v1/{$path}/".$this->enter($path, $content)->assertCreated()->json('id');
        $this->as($this->rival)->getJson($url)->assertNotFound();
        $this->getJson("/api/v1/{$path}")->assertOk()->assertJsonPath('meta.total', 0);
        $this->postJson("{$url}/amendments", ['version' => 1, 'reasonCode' => 'duplicate', 'enteredInError' => true])->assertNotFound();

        $this->as($this->doctor)->getJson($url)->assertOk();
        $this->assertSame(1, AuditEvent::query()->where('action', 'clinical.record.access')->count());

        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $this->as($this->doctor)->getJson($url)->assertNotFound();
        $this->postJson("{$url}/amendments?workspaceId={$this->workspace}", ['version' => 1, 'reasonCode' => 'incorrect_entry', ...$correction])->assertNotFound();
        $this->enter($path, $content, '2026-01-05T09:00:00Z')->assertForbidden();
        $this->as($this->patientUser)->getJson($url)->assertOk();
    }

    /**
     * @param  array<string, mixed>  $content
     */
    #[DataProvider('entries')]
    public function test_an_empty_record_is_filled_once_by_its_author(string $path, string $kind, array $content, array $correction): void
    {
        $record = $this->writeRecord($kind)->assertCreated()->assertJsonPath('hasContent', false)->json('id');
        $body = ['recordId' => $record, ...$content];
        $url = "/api/v1/{$path}";
        $this->as($this->rival)->postJson($url, $body)->assertNotFound();
        $this->as($this->doctor)->postJson($url, [...$body, 'patientId' => $this->patient])->assertUnprocessable();
        $wrongKind = $this->writeRecord($kind === 'allergy' ? 'diagnosis' : 'allergy')->json('id');
        $this->postJson($url, [...$body, 'recordId' => $wrongKind])->assertUnprocessable();
        $this->postJson($url, $body)->assertCreated()->assertJsonPath('record.id', $record);
        $this->postJson($url, $body)->assertConflict();
        $this->postJson($url, [...$body, ...$correction])->assertConflict();
    }

    public function test_diagnoses_and_allergies_are_patient_scoped(): void
    {
        $this->enter('diagnoses', ['display' => 'Asthma', 'clinicalStatus' => 'active'])->assertCreated();
        $this->enter('allergies', ['substance' => 'Penicillin', 'clinicalStatus' => 'resolved'])->assertCreated();

        $this->as($this->patientUser)
            ->getJson("/api/v1/diagnoses?patientId={$this->patient}")
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.display', 'Asthma');
        $this->getJson("/api/v1/allergies?patientId={$this->patient}")
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.substance', 'Penicillin');

        $other = User::factory()->create(['name' => 'Other Patient']);
        $otherPatient = $this->as($other)->postJson('/api/v1/patients', [
            'displayName' => 'Other Patient',
            'birthDate' => '1995-06-01',
            'administrativeGender' => 'other',
        ])->assertCreated()->json('id');

        $this->as($other)
            ->getJson("/api/v1/diagnoses?patientId={$this->patient}")
            ->assertOk()
            ->assertJsonPath('meta.total', 0);
        $this->getJson("/api/v1/allergies?patientId={$otherPatient}")
            ->assertOk()
            ->assertJsonPath('meta.total', 0);

        $this->app['auth']->forgetGuards();
        $this->flushSession();
        $this->getJson("/api/v1/diagnoses?patientId={$this->patient}")->assertUnauthorized();
        $this->getJson("/api/v1/allergies?patientId={$this->patient}")->assertUnauthorized();
    }

    public function test_a_left_out_field_does_not_make_two_entries_the_same(): void
    {
        $content = ['substance' => 'Penicillin', 'clinicalStatus' => 'active'];
        $this->enter('allergies', [...$content, 'reaction' => 'Rash'])->assertCreated();
        $this->enter('allergies', $content)->assertCreated();
        $this->enter('allergies', $content)->assertConflict();
    }

    public function test_an_encounter_links_entries_of_the_same_patient_and_workspace(): void
    {
        $encounter = $this->enter('encounters', ['encounterType' => 'outpatient'])->json('id');
        $note = $this->enter('clinical-notes', ['body' => 'Linked.', 'encounterId' => $encounter])->assertCreated()->json('id');
        $this->enter('clinical-notes', ['body' => 'Not linked.'])->assertCreated();
        $this->getJson("/api/v1/clinical-notes?encounterId={$encounter}")->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $note);
        $this->getJson("/api/v1/allergies?encounterId={$encounter}")->assertUnprocessable();

        // The same patient at another practice.
        $this->grant([['recordKind' => 'clinical_note', 'action' => 'write']], ['recipientWorkspaceId' => $this->rivalWorkspace])->assertCreated();
        $body = ['patientId' => $this->patient, 'workspaceId' => $this->rivalWorkspace, 'eventAt' => '2026-01-02T09:00:00Z', 'body' => 'Elsewhere.'];
        $this->as($this->rival)->postJson('/api/v1/clinical-notes', [...$body, 'encounterId' => $encounter])->assertUnprocessable()->assertJsonValidationErrors('encounterId');
        $this->postJson('/api/v1/clinical-notes', $body)->assertCreated();
    }

    public function test_linked_prescriptions_require_their_own_consent_and_a_completed_encounter(): void
    {
        $eventAt = now()->subMinutes(2)->toIso8601ZuluString();
        $encounter = $this->enter('encounters', ['encounterType' => 'outpatient'], $eventAt)
            ->assertCreated()->json('id');
        $this->enter('clinical-notes', ['body' => 'Synthetic visit note.', 'encounterId' => $encounter], $eventAt)
            ->assertCreated()->assertJsonPath('encounterId', $encounter);

        $prescription = [
            'encounterId' => $encounter,
            'medication' => 'Synthetic demo medication - not for clinical use',
            'instructions' => 'Synthetic demonstration only. Not for clinical use.',
        ];
        $this->enter('prescriptions', $prescription, now()->toIso8601ZuluString())->assertForbidden();

        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $consent = $this->grant([
            ['action' => 'read', 'recordKind' => 'encounter'],
            ['action' => 'write', 'recordKind' => 'encounter'],
            ['action' => 'read', 'recordKind' => 'clinical_note'],
            ['action' => 'write', 'recordKind' => 'clinical_note'],
            ['action' => 'read', 'recordKind' => 'prescription'],
            ['action' => 'write', 'recordKind' => 'prescription'],
        ])->assertCreated()->json('id');

        $this->enter('prescriptions', $prescription, now()->toIso8601ZuluString())->assertConflict();
        $this->postJson("/api/v1/encounters/{$encounter}/complete?workspaceId={$this->workspace}", ['version' => 1])->assertOk();

        $id = $this->enter('prescriptions', $prescription, now()->toIso8601ZuluString())
            ->assertCreated()->assertJsonPath('encounterId', $encounter)->json('id');
        $this->getJson("/api/v1/prescriptions?workspaceId={$this->workspace}&patientId={$this->patient}&encounterId={$encounter}")
            ->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);

        $this->as($this->patientUser)->postJson("/api/v1/consents/{$consent}/revoke")->assertOk();
        $this->enter('prescriptions', [...$prescription, 'instructions' => 'A later synthetic attempt.'], now()->toIso8601ZuluString())
            ->assertForbidden();
    }

    public function test_a_linked_prescription_cannot_cross_workspaces(): void
    {
        $eventAt = now()->subMinutes(2)->toIso8601ZuluString();
        $encounter = $this->enter('encounters', ['encounterType' => 'outpatient'], $eventAt)->assertCreated()->json('id');
        $this->grant([['action' => 'write', 'recordKind' => 'prescription']], [
            'recipientWorkspaceId' => $this->rivalWorkspace,
        ])->assertCreated();

        $this->as($this->rival)->postJson('/api/v1/prescriptions', [
            'patientId' => $this->patient,
            'workspaceId' => $this->rivalWorkspace,
            'eventAt' => now()->toIso8601ZuluString(),
            'encounterId' => $encounter,
            'medication' => 'Synthetic demo medication',
            'instructions' => 'Synthetic test only.',
        ])->assertUnprocessable()->assertJsonValidationErrors('encounterId');
        $this->assertDatabaseCount('prescriptions', 0);
    }

    /**
     * @return array<string, array{string, array<string, mixed>, string}>
     */
    public static function invalidEntries(): array
    {
        $observation = ['display' => 'Synthetic'];

        return [
            'code without its system' => ['diagnoses', ['display' => 'X', 'clinicalStatus' => 'active', 'code' => 'J30'], 'codingSystem'],
            'unknown status' => ['diagnoses', ['display' => 'X', 'clinicalStatus' => 'maybe'], 'clinicalStatus'],
            'blank note' => ['clinical-notes', ['body' => '   '], 'body'],
            'unknown visit type' => ['encounters', ['encounterType' => 'party'], 'encounterType'],
            'visit that starts ended' => ['encounters', ['encounterType' => 'outpatient', 'endedAt' => '2026-01-02T10:00:00Z'], 'endedAt'],
            'words as a number' => ['observations', [...$observation, 'valueKind' => 'numeric', 'value' => 'high'], 'value'],
            'text as a boolean' => ['observations', [...$observation, 'valueKind' => 'boolean', 'value' => 'yes'], 'value'],
            'unit on text' => ['observations', [...$observation, 'valueKind' => 'text', 'value' => 'clear', 'unit' => 'kg'], 'unit'],
            'no value' => ['observations', [...$observation, 'valueKind' => 'numeric'], 'value'],
        ];
    }

    /**
     * @param  array<string, mixed>  $content
     */
    #[DataProvider('invalidEntries')]
    public function test_invalid_content_is_refused(string $path, array $content, string $field): void
    {
        $this->enter($path, $content)->assertUnprocessable()->assertJsonValidationErrors($field);
        $this->assertDatabaseCount('patient_records', 0);
    }

    public function test_an_observation_keeps_its_exact_value(): void
    {
        foreach ([['numeric', '120', '120'], ['numeric', '0.050', '0.05'], ['numeric', 36.6, '36.6'], ['boolean', false, false], ['text', 'clear', 'clear']] as [$kind, $value, $expected]) {
            $id = $this->enter('observations', ['display' => 'Synthetic', 'valueKind' => $kind, 'value' => $value])->assertCreated()->json('id');
            $this->assertSame($expected, $this->getJson("/api/v1/observations/{$id}")->assertOk()->json('value'));
        }
    }
}
