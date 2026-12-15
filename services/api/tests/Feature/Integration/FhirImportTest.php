<?php

declare(strict_types=1);

namespace Tests\Feature\Integration;

use App\Modules\Interoperability\DataExchange\Jobs\PurgeExchangePayloads;
use App\Modules\Interoperability\DataExchange\Models\Exchange;
use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Support\ExchangeScenario;
use Tests\TestCase;

final class FhirImportTest extends TestCase
{
    use ExchangeScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createExchangeScenario();
    }

    private function assertNothingImported(): void
    {
        foreach (['patient_records', 'observations', 'diagnostic_reports', 'source_records'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
    }

    public function test_a_valid_bundle_enters_the_history_with_its_origin(): void
    {
        $exchange = $this->send($this->bundle())->assertStatus(202)->assertExactJsonStructure(['id', 'status', 'errorCode', 'receivedAt'])
            ->assertJson(['status' => 'completed', 'errorCode' => null])->json('id');

        $report = $this->as($this->patientUser)->getJson('/api/v1/diagnostic-results')->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.record.source.system', 'City Lab')->assertJsonPath('data.0.record.source.externalId', 'r1')
            ->assertJsonPath('data.0.record.sourceKind', 'external_system')->assertJsonPath('data.0.record.author', null)->json('data.0.id');
        $this->getJson("/api/v1/diagnostic-results/{$report}")->assertOk()->assertJson(['title' => 'Blood count', 'conclusion' => 'Normal.', 'reportStatus' => 'final'])
            ->assertJsonPath('results.0.record.eventAt', '2026-01-02T04:00:00Z')
            ->assertJsonPath('results.0.content.value', '13.5')->assertJsonPath('results.0.content.codeSystem', 'loinc')->assertJsonPath('results.0.content.unitCode', 'g/dL');

        $shown = $this->as($this->owner)->getJson("/api/v1/exchanges/{$exchange}")->assertOk()->assertJsonPath('retryable', false)->assertDontSee('Blood count');
        $this->assertSame(['matched', 'created', 'created'], array_column($shown->json('transformations'), 'status'));
        $this->getJson('/api/v1/transformations/'.$shown->json('transformations.1.id'))->assertOk()->assertJson(['resourceType' => 'Observation', 'externalId' => 'o1', 'exchangeId' => $exchange]);
        $this->as($this->doctor)->getJson('/api/v1/transformations/'.$shown->json('transformations.1.id'))->assertNotFound();
        $this->assertNull(Exchange::query()->sole()->payload);
        $this->assertSame(1, AuditEvent::query()->where(['action' => 'exchange.import', 'outcome' => 'success', 'actor_user_id' => null])->count());
    }

    public function test_the_receiving_workspace_can_correct_an_import(): void
    {
        $this->send($this->bundle())->assertJsonPath('status', 'completed');
        $report = $this->as($this->doctor)->getJson('/api/v1/diagnostic-results')->assertOk()->json('data.0.id');
        $this->postJson("/api/v1/diagnostic-results/{$report}/amendments", ['version' => 1, 'reasonCode' => 'incorrect_entry', 'title' => 'Full blood count'])->assertOk()
            ->assertJsonPath('record.source.system', 'City Lab')->assertJsonPath('record.amendments.0.previousContent.title', 'Blood count');

        // Sending the bundle again does not undo the correction.
        $this->send($this->bundle(), 'again')->assertJsonPath('status', 'completed');
        $this->as($this->doctor)->getJson("/api/v1/diagnostic-results/{$report}")->assertOk()->assertJsonPath('title', 'Full blood count');
    }

    public function test_only_the_connection_credential_opens_the_door(): void
    {
        $this->send($this->bundle(), credential: 'wrong')->assertUnauthorized();
        $this->send($this->bundle(), credential: '')->assertUnauthorized();
        // A signed-in person is not an external system.
        $this->as($this->owner)->postJson('/api/v1/exchanges/fhir/bundles', ['connectionId' => $this->connection, 'bundle' => $this->bundle()], ['Idempotency-Key' => 'a'])->assertUnauthorized();
        $this->send($this->bundle(), key: 'has space')->assertStatus(400);

        $right = $this->connection;
        $this->connection = '0198c0de-0000-7000-8000-000000000001';
        $this->send($this->bundle())->assertForbidden();
        $this->connection = $right;

        DB::table('workspaces')->where('id', $this->workspace)->update(['status' => 'inactive']);
        $this->send($this->bundle())->assertUnauthorized();
        $this->assertDatabaseCount('exchange_transactions', 0);

        // And the credential opens no other door.
        foreach (['exchanges', 'patients', 'diagnostic-results'] as $path) {
            $this->getJson("/api/v1/{$path}", ['Authorization' => 'Bearer '.$this->credential])->assertUnauthorized();
        }
    }

    public function test_the_same_key_never_imports_twice(): void
    {
        $first = $this->send($this->bundle())->assertStatus(202)->json('id');
        $this->send($this->bundle())->assertStatus(202)->assertJsonPath('id', $first);
        $this->send($this->bundle(['DiagnosticReport' => ['conclusion' => 'Changed.']]))->assertConflict();
        $this->assertDatabaseCount('exchange_transactions', 1);

        // A new key with the same resources finds them already here.
        $second = $this->send($this->bundle(), 'second')->assertStatus(202)->assertJsonPath('status', 'completed')->json('id');
        $this->assertSame(['matched', 'duplicate', 'duplicate'],
            array_column($this->as($this->owner)->getJson("/api/v1/exchanges/{$second}")->json('transformations'), 'status'));
        $this->assertDatabaseCount('patient_records', 2);
    }

    public function test_an_imported_record_is_never_overwritten(): void
    {
        $this->send($this->bundle())->assertJsonPath('status', 'completed');
        $value = ['valueQuantity' => ['value' => 99, 'unit' => 'g/dL']];
        $this->send($this->bundle(['Observation' => $value]), 'b')->assertStatus(202)->assertJson(['status' => 'rejected', 'errorCode' => 'version_conflict']);
        $this->send($this->bundle(['Observation' => [...$value, 'meta' => ['versionId' => '2']]]), 'c')->assertJson(['status' => 'rejected', 'errorCode' => 'resource_changed']);
        $this->assertDatabaseCount('observations', 1);
        $this->assertDatabaseMissing('observations', ['value_numeric' => 99]);
    }

    /**
     * @return array<string, array{array<string, array<string, mixed>>, string}>
     */
    public static function badBundles(): array
    {
        $entry = fn (array $resource): array => ['Bundle' => ['entry' => [['resource' => $resource]]]];

        return [
            'other bundle type' => [['Bundle' => ['type' => 'transaction']], 'invalid_bundle'],
            'empty bundle' => [['Bundle' => ['entry' => []]], 'invalid_bundle'],
            'unsupported resource' => [$entry(['resourceType' => 'MedicationRequest', 'id' => 'm1']), 'unsupported_resource'],
            'modifier' => [['Observation' => ['modifierExtension' => [['url' => 'x']]]], 'unsupported_field'],
            'unknown field' => [['Observation' => ['dataAbsentReason' => ['text' => 'x']]], 'unsupported_field'],
            'not final' => [['Observation' => ['status' => 'preliminary']], 'unsupported_status'],
            'unknown code system' => [['Observation' => ['code' => ['text' => 'x', 'coding' => [['system' => 'http://example.test', 'code' => '1']]]]], 'unsupported_code'],
            'comparator' => [['Observation' => ['valueQuantity' => ['value' => 5, 'comparator' => '<']]], 'invalid_value'],
            'two values' => [['Observation' => ['valueString' => 'x']], 'invalid_value'],
            'no value' => [['Observation' => ['valueQuantity' => null]], 'invalid_value'],
            'date without time' => [['Observation' => ['effectiveDateTime' => '2026-01-02']], 'invalid_time'],
            'impossible date' => [['Observation' => ['effectiveDateTime' => '2026-13-45T00:00:00Z']], 'invalid_time'],
            'future' => [['Observation' => ['effectiveDateTime' => '2099-01-01T00:00:00Z']], 'invalid_time'],
            'other subject' => [['Observation' => ['subject' => ['reference' => 'Patient/p2']]], 'invalid_reference'],
            // The same id in both resources must not hide one of them from the check.
            'other subject, same id' => [['Observation' => ['id' => 'r1', 'subject' => ['reference' => 'Patient/p2']], 'DiagnosticReport' => ['result' => [['reference' => 'Observation/r1']]]], 'invalid_reference'],
            'result from outside' => [['DiagnosticReport' => ['result' => [['reference' => 'https://example.test/Observation/o1']]]], 'invalid_reference'],
            'no result' => [['DiagnosticReport' => ['result' => null]], 'invalid_reference'],
            'identifier of another system' => [['Patient' => ['identifier' => [['system' => 'urn:other', 'value' => 'LAB-1']]]], 'patient_identifier'],
            'unknown patient' => [['Patient' => ['identifier' => [['system' => 'urn:swastholink:city-lab:patient', 'value' => 'LAB-9']]]], 'patient_not_mapped'],
            'other birth date' => [['Patient' => ['birthDate' => '1991-05-01']], 'patient_mismatch'],
            'no birth date' => [['Patient' => ['birthDate' => null]], 'patient_mismatch'],
        ];
    }

    /**
     * @param  array<string, array<string, mixed>>  $changes
     */
    #[DataProvider('badBundles')]
    public function test_a_bad_bundle_imports_nothing(array $changes, string $code): void
    {
        $id = $this->send($this->bundle($changes))->assertStatus(202)->assertJson(['status' => 'rejected', 'errorCode' => $code])->json('id');
        $this->assertNothingImported();
        $this->as($this->owner)->getJson("/api/v1/exchanges/{$id}")->assertOk()->assertJsonCount(1, 'transformations')->assertJsonPath('transformations.0.status', 'rejected');
        $this->assertSame(1, AuditEvent::query()->where(['action' => 'exchange.import', 'outcome' => 'failure'])->count());
    }

    public function test_one_bad_resource_undoes_the_good_ones(): void
    {
        $this->send($this->bundle(['DiagnosticReport' => ['status' => 'amended']]))->assertJson(['status' => 'rejected', 'errorCode' => 'unsupported_status']);
        $this->assertNothingImported();
    }

    public function test_nothing_is_imported_without_consent_until_a_retry(): void
    {
        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        // Permission to read, and permission for one person, do not let a system write.
        $readOnly = $this->grant([['recordKind' => 'observation', 'action' => 'read']])->assertCreated()->json('id');
        $this->grant([['recordKind' => 'observation', 'action' => 'write']], ['recipientWorkspaceId' => '', 'recipientProfessionalId' => $this->doctorId])->assertCreated();

        $id = $this->send($this->bundle())->assertJson(['status' => 'rejected', 'errorCode' => 'consent_missing'])->json('id');
        $this->assertNothingImported();
        $this->assertStringNotContainsString('Haemoglobin', (string) DB::table('exchange_transactions')->value('payload'));

        $retry = "/api/v1/exchanges/{$id}/retry";
        $this->as($this->doctor)->postJson($retry)->assertNotFound();
        $this->as($this->owner)->postJson($retry)->assertOk()->assertJson(['status' => 'rejected', 'attempts' => 2, 'retryable' => true]);

        $this->as($this->patientUser)->postJson("/api/v1/consents/{$readOnly}/revoke")->assertOk();
        $this->grant([['recordKind' => 'observation', 'action' => 'write'], ['recordKind' => 'diagnostic_report', 'action' => 'write']])->assertCreated();
        $this->as($this->owner)->postJson($retry)->assertOk()->assertJson(['status' => 'completed', 'attempts' => 3, 'errorCode' => null, 'retryable' => false]);
        $this->postJson($retry)->assertConflict();
        $this->assertDatabaseCount('diagnostic_reports', 1);
    }

    public function test_a_failed_run_is_tried_again_as_a_new_run(): void
    {
        $this->map('LAB-1', null)->assertOk();
        $this->send($this->bundle())->assertJsonPath('errorCode', 'patient_not_mapped');
        $run = $this->as($this->owner)->getJson('/api/v1/synchronizations')->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.status', 'failed')
            ->assertJsonPath('data.0.cursorAfter', null)->json('data.0.id');
        $this->map('LAB-1', $this->patient)->assertOk();

        $this->as($this->doctor)->postJson("/api/v1/synchronizations/{$run}/retry")->assertNotFound();
        $new = $this->as($this->owner)->postJson("/api/v1/synchronizations/{$run}/retry")->assertCreated()->assertJson(['status' => 'completed', 'exchangeCount' => 1, 'importedCount' => 1]);
        $this->assertSame(Exchange::query()->sole()->id, $new->json('cursorAfter'));
        $this->getJson("/api/v1/synchronizations/{$run}")->assertOk()->assertJsonPath('status', 'failed');
        $this->postJson("/api/v1/synchronizations/{$run}/retry")->assertConflict();
        $this->postJson('/api/v1/synchronizations/'.$new->json('id').'/retry')->assertConflict();
    }

    public function test_a_waiting_bundle_is_not_kept_for_long(): void
    {
        $this->map('LAB-1', null)->assertOk();
        $id = $this->send($this->bundle())->json('id');
        $this->send($this->bundle(['Bundle' => ['type' => 'transaction']]), 'hopeless');
        $this->assertSame(1, Exchange::query()->whereNotNull('payload')->count());

        $this->travel(Exchange::PAYLOAD_DAYS)->days();
        $this->travel(1)->minutes();
        $this->as($this->owner)->postJson("/api/v1/exchanges/{$id}/retry")->assertConflict();
        PurgeExchangePayloads::dispatchSync();
        $this->assertSame(0, Exchange::query()->whereNotNull('payload')->count());
    }

    public function test_a_key_that_brought_records_stays_with_its_patient(): void
    {
        $this->send($this->bundle())->assertJsonPath('status', 'completed');
        $other = $this->as($this->rival)->postJson('/api/v1/patients', ['displayName' => 'Other', 'birthDate' => '1990-05-01', 'administrativeGender' => 'female'])->assertCreated()->json('id');
        $this->postJson('/api/v1/consents', [...$this->consentBody([['recordKind' => 'diagnostic_report', 'action' => 'write'], ['recordKind' => 'observation', 'action' => 'write']]),
            'patientId' => $other, 'confirmed' => true])->assertCreated();
        $this->map('LAB-1', $other)->assertUnprocessable()->assertJsonValidationErrors('patientMappings.0.patientId');
        $this->map('LAB-2', $other)->assertOk();
    }
}
