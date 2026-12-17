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
            'immunization' => ['clinical/immunizations', 'immunization', ['vaccineCodeSystem' => 'cvx', 'vaccineCode' => '141', 'display' => 'Influenza vaccine', 'administeredAt' => '2026-01-02T09:00:00Z', 'status' => 'completed'], ['status' => 'not_done']],
        ];
    }

    /**
     * Entries the registry defines as read and create only, with no amendment.
     *
     * @return array<string, array{0: string, 1: string, 2: array<string, mixed>}>
     */
    public static function entriesWithoutAmendments(): array
    {
        return [
            'care_plan' => ['clinical/care-plans', 'care_plan', ['title' => 'Diabetes management plan', 'goalText' => 'Keep blood sugar below 8', 'startsOn' => '2026-01-01', 'endsOn' => '2026-06-30']],
        ];
    }

    /**
     * @param  array<string, mixed>  $content
     * @param  array<string, mixed>  $correction
     */
    #[DataProvider('entriesWithoutAmendments')]
    public function test_an_entry_without_amendments_is_written_and_read(string $path, string $kind, array $content): void
    {
        $entry = $this->enter($path, $content)->assertCreated()->assertJson($content)
            ->assertJson(['record' => ['recordKind' => $kind, 'hasContent' => true, 'status' => 'final']]);
        $url = "/api/v1/{$path}/".$entry->json('id');
        $this->enter($path, $content)->assertConflict();
        $this->as($this->patientUser)->getJson($url)->assertOk()->assertJson($content);
        $this->getJson("/api/v1/{$path}?patientId={$this->patient}")->assertOk()->assertJsonPath('meta.total', 1);

        // Care plans now support amendments; an empty amendment body is rejected.
        $this->postJson("{$url}/amendments", ['version' => 1, 'reasonCode' => 'incorrect_entry'])->assertUnprocessable();
    }

    /**
     * @param  array<string, mixed>  $content
     */
    #[DataProvider('entriesWithoutAmendments')]
    public function test_only_consent_opens_an_entry_without_amendments(string $path, string $kind, array $content): void
    {
        $url = "/api/v1/{$path}/".$this->enter($path, $content)->assertCreated()->json('id');
        $this->as($this->rival)->getJson($url)->assertNotFound();
        $this->getJson("/api/v1/{$path}")->assertOk()->assertJsonPath('meta.total', 0);

        $this->as($this->doctor)->getJson($url)->assertOk();
        $this->assertSame(1, AuditEvent::query()->where('action', 'clinical.record.access')->count());

        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $this->as($this->doctor)->getJson($url)->assertNotFound();
        $this->enter($path, $content, '2026-01-05T09:00:00Z')->assertForbidden();
        $this->as($this->patientUser)->getJson($url)->assertOk();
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
