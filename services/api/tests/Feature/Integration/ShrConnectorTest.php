<?php

declare(strict_types=1);

namespace Tests\Feature\Integration;

use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

/** Outbound Shared Health Record connector (gap G-20, Slice 30): off by default, mapping ready for the approved endpoint. */
final class ShrConnectorTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    private const string PATH = '/api/v1/interoperability/shr';

    private const string ENDPOINT = 'https://shr.example.test/fhir/Bundle';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
    }

    private function enable(): void
    {
        config(['interoperability.shr.enabled' => true, 'interoperability.shr.endpoint' => self::ENDPOINT]);
    }

    /**
     * @return array{0: string, 1: string} the observation id, and the record id its FHIR resource carries
     */
    private function observation(): array
    {
        $id = $this->enter('observations', ['display' => 'Haemoglobin', 'codeSystem' => 'loinc', 'code' => '718-7',
            'valueKind' => 'numeric', 'value' => '13.5', 'unit' => 'g/dL', 'unitCode' => 'g/dL'])->assertCreated()->json('id');

        return [(string) $id, (string) DB::table('observations')->where('id', $id)->value('record_id')];
    }

    /**
     * @param  list<string>  $observationIds
     * @return array{0: string, 1: string} the report id, and the record id its FHIR resource carries
     */
    private function report(array $observationIds, string $title = 'Blood count', string $status = 'final'): array
    {
        $id = $this->enter('diagnostic-results', ['title' => $title, 'reportStatus' => $status, 'issuedAt' => '2026-01-02T12:00:00Z',
            'conclusion' => 'Normal.', 'observationIds' => $observationIds])->assertCreated()->json('id');

        return [(string) $id, (string) DB::table('diagnostic_reports')->where('id', $id)->value('record_id')];
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function send(array $overrides = []): TestResponse
    {
        return $this->as($this->owner)->postJson(self::PATH.'/submissions',
            [...['workspaceId' => $this->workspace, 'patientId' => $this->patient], ...$overrides]);
    }

    public function test_the_connector_is_disabled_by_default(): void
    {
        Http::fake();

        $this->as($this->doctor)->getJson(self::PATH.'/status')->assertOk()
            ->assertExactJson(['enabled' => false, 'endpointConfigured' => false, 'igVersion' => '0.5.0']);
        $this->as($this->doctor)->getJson(self::PATH.'/submissions')->assertOk()->assertJsonPath('meta.total', 0);

        $this->send()->assertStatus(503);
        $this->assertDatabaseCount('shr_submissions', 0);
        Http::assertNothingSent();
    }

    public function test_an_enabled_connector_still_refuses_without_a_secure_endpoint(): void
    {
        Http::fake();
        config(['interoperability.shr.enabled' => true]);

        $this->as($this->owner)->getJson(self::PATH.'/status')->assertOk()
            ->assertJson(['enabled' => true, 'endpointConfigured' => false]);
        $this->send()->assertStatus(503);
        $this->assertDatabaseCount('shr_submissions', 0);

        // A plain http endpoint is refused too.
        config(['interoperability.shr.endpoint' => 'http://shr.example.test/fhir/Bundle']);
        $this->as($this->owner)->getJson(self::PATH.'/status')->assertOk()->assertJson(['endpointConfigured' => true]);
        $this->send()->assertStatus(503);
        $this->assertDatabaseCount('shr_submissions', 0);
        Http::assertNothingSent();
    }

    public function test_a_submission_sends_the_patient_and_the_workspaces_records_as_a_fhir_bundle(): void
    {
        $this->enable();
        Http::fake([self::ENDPOINT => Http::response(['resourceType' => 'OperationOutcome'], 201)]);
        [$observationId, $observationRecord] = $this->observation();
        [, $reportRecord] = $this->report([$observationId]);
        // A preliminary report is not sent: only final results leave.
        $this->report([$observationId], 'Liver panel', 'preliminary');

        $created = $this->send()->assertCreated()->assertJson([
            'status' => 'sent', 'patientId' => $this->patient, 'workspaceId' => $this->workspace, 'attempts' => 1,
            'resourceCount' => 3, 'responseCode' => 201, 'errorCode' => null, 'errorDetail' => null, 'requestedBy' => $this->owner->id,
        ]);
        $id = $created->json('id');
        $this->assertNotEmpty($created->json('submittedAt'));
        $this->assertSame(64, strlen((string) $created->json('bundleDigest')));

        $displayName = (string) DB::table('patients')->where('id', $this->patient)->value('display_name');
        Http::assertSent(function (ClientRequest $request) use ($id, $displayName, $observationRecord, $reportRecord): bool {
            if ($request->url() !== self::ENDPOINT || $request->method() !== 'POST') {
                return false;
            }
            $bundle = json_decode($request->body(), true);
            $resources = array_column($bundle['entry'] ?? [], 'resource');

            return $request->header('Content-Type')[0] === 'application/fhir+json'
                && $request->header('X-Correlation-Id')[0] === $id
                && $request->header('X-SHR-IG-Version')[0] === '0.5.0'
                && $bundle['resourceType'] === 'Bundle' && $bundle['type'] === 'collection'
                && array_column($resources, 'resourceType') === ['Patient', 'Observation', 'DiagnosticReport']
                && $resources[0]['id'] === $this->patient && $resources[0]['name'] === [['text' => $displayName]]
                && $resources[0]['identifier'] === [['system' => 'urn:swastholink:patient', 'value' => $this->patient]]
                && $resources[1]['id'] === $observationRecord && $resources[1]['status'] === 'final'
                && $resources[1]['subject'] === ['reference' => 'Patient/'.$this->patient]
                && $resources[1]['code']['coding'][0] === ['system' => 'http://loinc.org', 'code' => '718-7', 'display' => 'Haemoglobin']
                && $resources[1]['effectiveDateTime'] === '2026-01-02T09:00:00Z'
                && $resources[1]['valueQuantity'] === ['value' => 13.5, 'unit' => 'g/dL', 'system' => 'http://unitsofmeasure.org', 'code' => 'g/dL']
                && $resources[2]['id'] === $reportRecord && $resources[2]['code'] === ['text' => 'Blood count']
                && $resources[2]['subject'] === ['reference' => 'Patient/'.$this->patient]
                && $resources[2]['conclusion'] === 'Normal.' && $resources[2]['issued'] === '2026-01-02T12:00:00Z'
                && $resources[2]['result'] === [['reference' => 'Observation/'.$observationRecord]];
        });

        $this->assertSame(1, AuditEvent::query()->where(['action' => 'shr_submission.create', 'outcome' => 'success'])->count());
        // A reader may see the submission in their workspace; another workspace sees nothing.
        $this->as($this->doctor)->getJson(self::PATH.'/submissions/'.$id)->assertOk()->assertJson(['id' => $id, 'status' => 'sent']);
        $this->as($this->rival)->getJson(self::PATH.'/submissions/'.$id)->assertNotFound();
        $this->as($this->rival)->getJson(self::PATH.'/submissions')->assertOk()->assertJsonPath('meta.total', 0);
    }

    public function test_a_failed_send_is_kept_and_can_be_tried_again_once_the_endpoint_answers(): void
    {
        $this->enable();
        Http::fake([self::ENDPOINT => Http::sequence()->push('unavailable', 500)->push(['resourceType' => 'OperationOutcome'], 200)]);
        $this->observation();

        $created = $this->send()->assertCreated()->assertJson([
            'status' => 'failed', 'attempts' => 1, 'responseCode' => 500, 'errorCode' => 'http_error',
            'errorDetail' => 'The SHR endpoint answered 500.',
        ]);
        $id = $created->json('id');
        $this->assertNull($created->json('submittedAt'));

        // Someone who can only read may see it but not retry it.
        $this->as($this->doctor)->postJson(self::PATH.'/submissions/'.$id.'/retry')->assertForbidden();
        // Switching the connector off again closes the retry as well.
        config(['interoperability.shr.enabled' => false]);
        $this->as($this->owner)->postJson(self::PATH.'/submissions/'.$id.'/retry')->assertStatus(503);
        $this->enable();

        $this->as($this->owner)->postJson(self::PATH.'/submissions/'.$id.'/retry')->assertOk()->assertJson([
            'status' => 'sent', 'attempts' => 2, 'responseCode' => 200, 'errorCode' => null, 'errorDetail' => null,
        ]);
        $this->assertSame(1, AuditEvent::query()->where(['action' => 'shr_submission.retry', 'outcome' => 'success'])->count());

        // A submission that went through is not sent again.
        $this->as($this->owner)->postJson(self::PATH.'/submissions/'.$id.'/retry')->assertConflict();
        $this->assertSame(1, AuditEvent::query()->where('action', 'shr_submission.retry')->count());
        Http::assertSentCount(2);
    }

    public function test_an_unreachable_endpoint_is_recorded_without_a_response_code(): void
    {
        $this->enable();
        Http::fake(fn () => throw new ConnectionException('Connection timed out'));
        $this->observation();

        $this->send()->assertCreated()->assertJson([
            'status' => 'failed', 'attempts' => 1, 'responseCode' => null, 'errorCode' => 'connection_error',
            'errorDetail' => 'The SHR endpoint could not be reached.',
        ]);
        $this->assertStringNotContainsString('Haemoglobin', (string) DB::table('shr_submissions')->value('error_detail'));
    }

    public function test_only_a_manager_of_the_workspace_may_send_and_readers_see_only_their_workspaces(): void
    {
        $this->enable();
        Http::fake([self::ENDPOINT => Http::response(['resourceType' => 'OperationOutcome'], 200)]);
        $body = ['workspaceId' => $this->workspace, 'patientId' => $this->patient];

        // A member who may read the workspace cannot send.
        $this->as($this->doctor)->postJson(self::PATH.'/submissions', $body)->assertForbidden();
        // A manager of another workspace cannot send this workspace's records.
        $this->as($this->rival)->postJson(self::PATH.'/submissions', $body)->assertForbidden();
        $this->assertDatabaseCount('shr_submissions', 0);
        Http::assertNothingSent();

        $id = $this->send()->assertCreated()->json('id');
        $this->as($this->doctor)->getJson(self::PATH.'/submissions')->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.id', $id)->assertJsonPath('data.0.patientId', $this->patient);
        $this->as($this->doctor)->getJson(self::PATH.'/submissions?status=sent')->assertOk()->assertJsonPath('meta.total', 1);
        $this->as($this->doctor)->getJson(self::PATH.'/submissions?status=failed')->assertOk()->assertJsonPath('meta.total', 0);
        $this->as($this->doctor)->getJson(self::PATH.'/submissions/'.$id)->assertOk()->assertJsonPath('status', 'sent');
        $this->as($this->rival)->getJson(self::PATH.'/submissions')->assertOk()->assertJsonPath('meta.total', 0);
        $this->as($this->rival)->getJson(self::PATH.'/submissions/'.$id)->assertNotFound();
    }
}
