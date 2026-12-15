<?php

declare(strict_types=1);

namespace Tests\Feature\Support;

use Illuminate\Testing\TestResponse;

/** A laboratory connected to the clinic, with the patient mapped as "LAB-1". */
trait ExchangeScenario
{
    use ClinicalScenario;

    private string $system;

    private string $connection;

    private string $credential;

    private function createExchangeScenario(): void
    {
        $this->createClinicalScenario();
        $this->system = $this->as($this->owner)->postJson('/api/v1/external-systems',
            ['workspaceId' => $this->workspace, 'name' => 'City Lab', 'systemKey' => 'city-lab', 'adapterType' => 'fhir_r4'])->assertCreated()->json('id');
        $this->map('LAB-1', $this->patient)->assertOk();
        $this->connection = $this->postJson('/api/v1/system-connections', ['externalSystemId' => $this->system, 'allowedDirection' => 'inbound'])->assertCreated()->json('id');
        $this->credential = $this->postJson("/api/v1/system-connections/{$this->connection}/activate")->assertOk()->json('credential');
    }

    private function map(string $key, ?string $patientId): TestResponse
    {
        $version = $this->as($this->owner)->getJson("/api/v1/external-systems/{$this->system}")->assertOk()->json('version');

        return $this->patchJson("/api/v1/external-systems/{$this->system}", ['version' => $version, 'patientMappings' => [['externalPatientKey' => $key, 'patientId' => $patientId]]]);
    }

    /**
     * @param  array<string, mixed>  $bundle
     */
    private function send(array $bundle, string $key = 'first', ?string $credential = null): TestResponse
    {
        $this->app['auth']->forgetGuards();

        return $this->flushSession()->postJson('/api/v1/exchanges/fhir/bundles', ['connectionId' => $this->connection, 'bundle' => $bundle],
            ['Authorization' => 'Bearer '.($credential ?? $this->credential), 'Idempotency-Key' => $key]);
    }

    /**
     * A synthetic bundle. The changes replace fields of the named resource; null removes one.
     *
     * @param  array<string, array<string, mixed>>  $changes
     * @return array<string, mixed>
     */
    private function bundle(array $changes = []): array
    {
        $subject = ['reference' => 'Patient/p1'];
        $resources = [
            'Patient' => ['id' => 'p1', 'identifier' => [['system' => 'urn:swastholink:city-lab:patient', 'value' => 'LAB-1']], 'birthDate' => '1990-05-01'],
            'Observation' => ['id' => 'o1', 'status' => 'final', 'subject' => $subject, 'effectiveDateTime' => '2026-01-02T10:00:00+06:00',
                'code' => ['coding' => [['system' => 'http://loinc.org', 'code' => '718-7', 'display' => 'Haemoglobin']]],
                'valueQuantity' => ['value' => 13.5, 'unit' => 'g/dL', 'system' => 'http://unitsofmeasure.org', 'code' => 'g/dL']],
            'DiagnosticReport' => ['id' => 'r1', 'status' => 'final', 'subject' => $subject, 'issued' => '2026-01-02T08:00:00Z', 'effectiveDateTime' => '2026-01-02T04:00:00Z',
                'code' => ['text' => 'Blood count'], 'conclusion' => 'Normal.', 'result' => [['reference' => 'Observation/o1']]],
        ];
        $entries = [];
        foreach ($resources as $type => $resource) {
            $resource = array_filter([...$resource, ...($changes[$type] ?? [])], fn (mixed $value): bool => $value !== null);
            $entries[] = ['resource' => ['resourceType' => $type, ...$resource]];
        }

        return ['resourceType' => 'Bundle', 'type' => 'collection', 'entry' => $entries, ...($changes['Bundle'] ?? [])];
    }
}
