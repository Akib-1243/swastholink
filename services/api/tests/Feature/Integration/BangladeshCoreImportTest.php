<?php

declare(strict_types=1);

namespace Tests\Feature\Integration;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Support\ExchangeScenario;
use Tests\TestCase;

/**
 * A laboratory report in the shape of the Bangladesh Core guide, bd.fhir.core 0.5.0.
 * The fields follow the guide's own examples; every person and number is synthetic.
 */
final class BangladeshCoreImportTest extends TestCase
{
    use ExchangeScenario, RefreshDatabase;

    private const string GUIDE = 'https://fhir.dghs.gov.bd/core';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createExchangeScenario();
        $this->map('uhid:90000000001', $this->patient)->assertOk();
    }

    /**
     * Dotted paths below the resource id, such as "hgb.status". Null removes the field.
     *
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private static function labReport(array $changes = []): array
    {
        $guide = self::GUIDE;
        $loinc = fn (string $code, string $display): array => ['coding' => [['system' => 'http://loinc.org', 'code' => $code, 'display' => $display]]];
        $gram = fn (int $value): array => ['value' => $value, 'unit' => 'g/dL', 'system' => 'http://unitsofmeasure.org', 'code' => 'g/dL'];
        $flag = fn (string $code): array => [['coding' => [['system' => 'http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation', 'code' => $code]]]];
        $shared = ['status' => 'final', 'subject' => ['reference' => 'Patient/pat', 'display' => 'Pat Patient'], 'encounter' => ['reference' => 'Encounter/enc'],
            'effectiveDateTime' => '2026-01-02T04:10:00Z', 'issued' => '2026-01-02T08:30:00Z', 'performer' => [['reference' => 'Organization/org']]];
        $observation = fn (string $profile, string $number): array => ['resourceType' => 'Observation', 'meta' => ['profile' => ["{$guide}/StructureDefinition/{$profile}"]], ...$shared,
            'identifier' => [['system' => "{$guide}/identifier/lab-accession", 'value' => $number]],
            'category' => [['coding' => [['system' => 'http://terminology.hl7.org/CodeSystem/observation-category', 'code' => 'laboratory']]]]];

        $resources = [
            'pat' => ['resourceType' => 'Patient',
                'extension' => [['url' => 'http://hl7.org/fhir/StructureDefinition/patient-religion', 'valueCodeableConcept' => ['coding' => [['system' => "{$guide}/CodeSystem/bd-religions", 'code' => '1']]]]],
                'identifier' => [['system' => 'http://dghs.gov.bd/identifier/uhid', 'value' => '90000000001'],
                    ['type' => ['coding' => [['system' => "{$guide}/CodeSystem/bd-identifier-type", 'code' => 'NID']]], 'system' => 'http://dghs.gov.bd/identifier/nid', 'value' => '0000000001']],
                'name' => [['use' => 'official', 'text' => 'Pat Patient', '_text' => ['extension' => [['url' => "{$guide}/StructureDefinition/bd-name-en", 'valueString' => 'Pat Patient'],
                    ['url' => "{$guide}/StructureDefinition/bd-name-bn", 'valueString' => 'প্যাট']]]]],
                'gender' => 'female', 'birthDate' => '1990-05-01',
                'address' => [['extension' => [['url' => "{$guide}/StructureDefinition/bd-divisions", 'valueCodeableConcept' => ['coding' => [['system' => "{$guide}/CodeSystem/bd-geocodes", 'code' => '30']]]]], 'district' => '3026', 'country' => 'BD']]],
            'enc' => ['resourceType' => 'Encounter', 'status' => 'finished', 'class' => ['code' => 'AMB'], 'subject' => ['reference' => 'Patient/pat'], 'serviceProvider' => ['reference' => 'Organization/org']],
            'org' => ['resourceType' => 'Organization', 'name' => 'Synthetic Hospital'],
            'doc' => ['resourceType' => 'Practitioner', 'name' => [['use' => 'official', 'family' => 'Synthetic']]],
            'cbc' => [...$observation('bd-lab-panel-observation', 'L-1'), 'code' => $loinc('58410-2', 'CBC panel - Blood by Automated count'), 'hasMember' => [['reference' => 'Observation/hgb'], ['reference' => 'Observation/plt']]],
            'hgb' => [...$observation('bd-lab-result-observation', 'L-1-HGB'), 'code' => $loinc('718-7', 'Hemoglobin [Mass/volume] in Blood'), 'valueQuantity' => ['value' => 11.8, 'unit' => 'g/dL', 'system' => 'http://unitsofmeasure.org', 'code' => 'g/dL'],
                'interpretation' => $flag('L'), 'referenceRange' => [['low' => $gram(13), 'high' => $gram(17), 'text' => '13.0 - 17.0 g/dL']], 'derivedFrom' => [['reference' => 'Observation/cbc']]],
            'plt' => [...$observation('bd-lab-result-observation', 'L-1-PLT'), 'code' => $loinc('777-3', 'Platelets [#/volume] in Blood'), 'valueQuantity' => ['value' => 250, 'unit' => '10*3/uL', 'system' => 'http://unitsofmeasure.org', 'code' => '10*3/uL'],
                'referenceRange' => [['low' => ['value' => 150, 'unit' => '10*3/uL']]], 'derivedFrom' => [['reference' => 'Observation/cbc']]],
            'hbs' => [...$observation('bd-lab-result-observation', 'L-2'), 'code' => $loinc('5196-1', 'Hepatitis B virus surface Ag'), 'valueCodeableConcept' => $loinc('LA6577-6', 'Negative'), 'interpretation' => $flag('N')],
            'rep' => ['resourceType' => 'DiagnosticReport', 'meta' => ['profile' => ["{$guide}/StructureDefinition/bd-lab-report"]], ...$shared, 'identifier' => [['system' => "{$guide}/identifier/lab-report", 'value' => 'LR-1']],
                'category' => [['coding' => [['system' => 'http://terminology.hl7.org/CodeSystem/v2-0074', 'code' => 'LAB']]]], 'code' => $loinc('11502-2', 'Laboratory report'),
                'resultsInterpreter' => [['reference' => 'Practitioner/doc']], 'result' => [['reference' => 'Observation/cbc'], ['reference' => 'Observation/hbs']], 'conclusion' => 'Synthetic.'],
        ];
        foreach ($changes as $path => $value) {
            data_set($resources, $path, $value);
        }

        return ['resourceType' => 'Bundle', 'type' => 'collection', 'entry' => array_map(
            fn (array $resource, string $id): array => ['resource' => ['id' => $id, ...array_filter($resource, fn (mixed $field): bool => $field !== null)]], $resources, array_keys($resources))];
    }

    public function test_a_national_laboratory_report_enters_the_history(): void
    {
        $exchange = $this->send(self::labReport())->assertStatus(202)->assertJson(['status' => 'completed', 'errorCode' => null])->json('id');

        $id = $this->as($this->patientUser)->getJson('/api/v1/diagnostic-results')->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.title', 'CBC panel - Blood by Automated count, Hepatitis B virus surface Ag')->json('data.0.id');
        $results = array_column($this->getJson("/api/v1/diagnostic-results/{$id}")->assertOk()->json('results'), 'content');
        $this->assertCount(3, $results);
        $byCode = array_column($results, null, 'code');
        $this->assertSame(['11.8', 'L', '13.0 - 17.0 g/dL'], [$byCode['718-7']['value'], $byCode['718-7']['interpretation'], $byCode['718-7']['referenceRange']]);
        $this->assertSame(['250', null, '≥ 150 10*3/uL'], [$byCode['777-3']['value'], $byCode['777-3']['interpretation'], $byCode['777-3']['referenceRange']]);
        $this->assertSame(['Negative', 'loinc', 'LA6577-6', 'N'], [$byCode['5196-1']['value'], $byCode['5196-1']['valueCodeSystem'], $byCode['5196-1']['valueCode'], $byCode['5196-1']['interpretation']]);

        // The visit, hospital, doctor and panel were read, and the manager can see that nothing was made from them.
        $outcomes = $this->as($this->owner)->getJson("/api/v1/exchanges/{$exchange}")->assertOk()->json('transformations');
        $this->assertSame(['matched' => 1, 'skipped' => 4, 'created' => 4], array_count_values(array_column($outcomes, 'status')));
        $this->assertDatabaseCount('encounters', 0);
        $this->assertDatabaseCount('patient_records', 4);
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function badReports(): array
    {
        $other = [['reference' => 'Observation/hbs']];

        return [
            'health id without a value' => [['pat.identifier' => [['system' => 'http://dghs.gov.bd/identifier/uhid']]], 'patient_identifier'],
            'two health ids' => [['pat.identifier.1.system' => 'http://dghs.gov.bd/identifier/uhid'], 'patient_identifier'],
            'only a national ID card' => [['pat.identifier.0.system' => 'http://dghs.gov.bd/identifier/brn'], 'patient_identifier'],
            'unknown health id' => [['pat.identifier.0.value' => '90000000002'], 'patient_not_mapped'],
            'unknown extension' => [['pat.extension.0.url' => 'https://example.test/x'], 'unsupported_field'],
            'extension on a result' => [['hgb.extension' => [['url' => self::GUIDE.'/StructureDefinition/bd-name-en']]], 'unsupported_field'],
            'visit of someone else' => [['enc.subject.reference' => 'Patient/other'], 'invalid_reference'],
            'panel with a value' => [['cbc.valueString' => 'x'], 'unsupported_field'],
            'panel not final' => [['cbc.status' => 'preliminary'], 'unsupported_status'],
            'panel inside itself' => [['cbc.hasMember' => [['reference' => 'Observation/cbc']]], 'invalid_reference'],
            'empty panel' => [['cbc.hasMember' => []], 'invalid_reference'],
            'panel without its result' => [['cbc.hasMember' => [['reference' => 'Observation/plt']]], 'invalid_reference'],
            'result names no panel' => [['hgb.derivedFrom' => $other], 'invalid_reference'],
            'unknown answer code' => [['hbs.valueCodeableConcept.coding.0.system' => 'https://example.test'], 'unsupported_code'],
            'unknown flag' => [['hgb.interpretation.0.coding.0.code' => 'ODD'], 'unsupported_code'],
            'two flags' => [['hgb.interpretation.1' => ['coding' => [['system' => 'http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation', 'code' => 'H']]]], 'unsupported_code'],
            'range for an age' => [['hgb.referenceRange.0.age' => ['low' => ['value' => 18]]], 'invalid_value'],
            'two ranges' => [['hgb.referenceRange.1' => ['text' => '12 - 15']], 'invalid_value'],
            'a comment we cannot keep' => [['hgb.note' => [['text' => 'Sample was damaged.']]], 'unsupported_field'],
        ];
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    #[DataProvider('badReports')]
    public function test_what_cannot_be_kept_safely_is_refused(array $changes, string $code): void
    {
        $this->send(self::labReport($changes))->assertStatus(202)->assertJson(['status' => 'rejected', 'errorCode' => $code]);
        $this->assertDatabaseCount('patient_records', 0);
    }

    public function test_the_own_number_and_the_health_id_are_never_mixed(): void
    {
        $other = $this->as($this->rival)->postJson('/api/v1/patients', ['displayName' => 'Other', 'birthDate' => '1990-05-01', 'administrativeGender' => 'female'])->assertCreated()->json('id');
        $this->postJson('/api/v1/consents', [...$this->consentBody([['recordKind' => 'diagnostic_report', 'action' => 'write']]), 'patientId' => $other, 'confirmed' => true])->assertCreated();

        // The laboratory's own number 90000000002 is not the health ID 90000000002.
        $this->map('90000000002', $this->patient)->assertOk();
        $this->send(self::labReport(['pat.identifier.0.value' => '90000000002']), 'a')->assertJson(['status' => 'rejected', 'errorCode' => 'patient_not_mapped']);

        // Two numbers for two people name nobody, even with the same birth date.
        $this->map('LAB-2', $other)->assertOk();
        $this->send(self::labReport(['pat.identifier.1' => ['system' => 'urn:swastholink:city-lab:patient', 'value' => 'LAB-2']]), 'b')->assertJson(['status' => 'rejected', 'errorCode' => 'patient_mismatch']);
        $this->send(self::labReport(['pat.identifier.1' => ['system' => 'urn:swastholink:city-lab:patient', 'value' => 'LAB-1']]), 'c')->assertJsonPath('status', 'completed');
    }

    public function test_a_changed_panel_is_not_taken_for_a_repeat(): void
    {
        $this->send(self::labReport(), 'a')->assertJsonPath('status', 'completed');
        $this->send(self::labReport(), 'b')->assertJsonPath('status', 'completed');
        $this->send(self::labReport(['cbc.code.coding.0.display' => 'Other panel']), 'c')->assertJson(['status' => 'rejected', 'errorCode' => 'version_conflict']);
        $this->assertDatabaseCount('patient_records', 4);
    }

    public function test_a_corrected_value_loses_the_laboratory_flag(): void
    {
        $this->send(self::labReport())->assertJsonPath('status', 'completed');
        $list = $this->as($this->doctor)->getJson('/api/v1/observations')->assertOk()->json('data');
        $id = array_column($list, 'id', 'code')['718-7'];
        $this->postJson("/api/v1/observations/{$id}/amendments", ['version' => 1, 'reasonCode' => 'incorrect_entry', 'valueKind' => 'numeric', 'value' => '14.8', 'unit' => 'g/dL'])->assertOk()
            ->assertJson(['value' => '14.8', 'interpretation' => null, 'referenceRange' => null])
            ->assertJsonPath('record.amendments.0.previousContent.interpretation', 'L');
    }
}
