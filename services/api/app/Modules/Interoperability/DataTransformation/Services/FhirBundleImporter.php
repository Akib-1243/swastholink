<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataTransformation\Services;

use App\Integrations\Healthcare\Protocols\FHIR\FhirException;
use App\Integrations\Healthcare\Protocols\FHIR\FhirResourceMapper;
use App\Integrations\Healthcare\Protocols\FHIR\Validators\FhirBundleValidator;
use App\Modules\Clinical\Observations\Models\Observation;
use App\Modules\Clinical\PatientRecords\Actions\CreatePatientRecord;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Diagnostics\DiagnosticResults\Enums\DiagnosticResultStatus;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\DataExchange\Enums\ExchangeErrorCode;
use App\Modules\Interoperability\DataExchange\Models\Exchange;
use App\Modules\Interoperability\DataExchange\Models\ExternalPatientMapping;
use App\Modules\Interoperability\DataExchange\Models\SourceRecord;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Support\Str;

/**
 * Writes the results of one bundle into the history of one known patient.
 * Call inside a transaction: a refusal must undo everything before it.
 *
 * @phpstan-type Outcome array{resource_type: string, external_id: string, status: string, error_code: null, record_id: string|null}
 */
final class FhirBundleImporter
{
    public function __construct(
        private FhirBundleValidator $validator,
        private FhirResourceMapper $mapper,
        private ConsentEvaluationService $consents,
        private CreatePatientRecord $records,
    ) {}

    /**
     * @return list<Outcome>
     */
    public function import(IntegrationConnection $connection, Exchange $exchange): array
    {
        $system = $connection->system ?? throw new FhirException(ExchangeErrorCode::Internal);
        /** @var array<string, mixed> $content */
        $content = json_decode((string) $exchange->payload, true, 64, JSON_THROW_ON_ERROR);
        $bundle = $this->validator->read($content);

        $named = $this->mapper->patient($bundle['patient'], $system->patientIdentifierSystem());
        $patientId = $this->externalId($bundle['patient']);
        $patient = $this->knownPatient($system->id, $named, $patientId);
        $encounters = array_filter($bundle['context'], fn (array $resource): bool => $resource['resourceType'] === 'Encounter');
        foreach ([$bundle['observations'], $bundle['panels'], $bundle['reports'], $encounters] as $resources) {
            foreach ($resources as $resource) {
                $subject = $this->mapper->reference($resource, $resource['subject'] ?? null);
                if (($bundle['references'][$subject] ?? null) !== "Patient/{$patientId}") {
                    $this->refuseReference($resource);
                }
            }
        }

        $outcomes = [$this->outcome($bundle['patient'], 'matched')];
        foreach ($bundle['context'] as $resource) {
            $outcomes[] = $this->outcome($resource, 'skipped');
        }

        $results = [];
        foreach ($bundle['observations'] as $id => $resource) {
            $content = $this->mapper->observation($resource);
            $outcome = $this->store($connection, $exchange, $patient, $resource, new Observation($content));
            $results["Observation/{$id}"] = ['title' => $content['display'], 'ids' => [Observation::query()->where('record_id', $outcome['record_id'])->valueOrFail('id')]];
            $outcomes[] = $outcome;
        }
        $panels = $this->panels($bundle, $results);
        foreach ($bundle['panels'] as $resource) {
            $outcomes[] = $this->outcome($resource, 'skipped');
        }

        foreach ($bundle['reports'] as $resource) {
            $data = $this->mapper->diagnosticReport($resource);
            $titles = [];
            $observationIds = [];
            $used = [];
            foreach ($data['results'] as $reference) {
                $name = $bundle['references'][$reference] ?? '';
                $result = $panels[$name] ?? $results[$name] ?? $this->refuseReference($resource);
                $titles[] = $result['title'];
                $observationIds = [...$observationIds, ...$result['ids']];
                if (isset($panels[$name])) {
                    $used[$name] = $bundle['panels'][substr($name, strlen('Observation/'))];
                }
            }
            $report = new DiagnosticReport(['title' => $data['title'] ?? Str::limit(implode(', ', $titles), 250), 'conclusion' => $data['conclusion'],
                'issued_at' => $data['issued_at'], 'report_status' => DiagnosticResultStatus::Final]);
            // A panel has no record of its own, so a change in it must count as a change of the report.
            $outcome = $this->store($connection, $exchange, $patient, $resource, $report, $used);
            if ($outcome['status'] === 'created') {
                $report->setObservations(array_values(array_unique($observationIds)));
            }
            $outcomes[] = $outcome;
        }

        return $outcomes;
    }

    /**
     * What each panel holds. A result may name its panel, and then the panel must name it too.
     *
     * @param  array{observations: array<string, array<array-key, mixed>>, panels: array<string, array<array-key, mixed>>, references: array<string, string>, ...}  $bundle
     * @param  array<string, array{title: string, ids: list<string>}>  $results
     * @return array<string, array{title: string, ids: list<string>}>
     */
    private function panels(array $bundle, array $results): array
    {
        $panels = [];
        $members = [];
        foreach ($bundle['panels'] as $id => $resource) {
            $panel = $this->mapper->panel($resource);
            $ids = [];
            foreach ($panel['members'] as $reference) {
                $name = $bundle['references'][$reference] ?? '';
                $ids = [...$ids, ...($results[$name] ?? $this->refuseReference($resource))['ids']];
                $members["Observation/{$id}"][$name] = true;
            }
            $panels["Observation/{$id}"] = ['title' => $panel['title'], 'ids' => $ids];
        }
        foreach ($bundle['observations'] as $id => $resource) {
            foreach (isset($resource['derivedFrom']) ? $this->mapper->references($resource, 'derivedFrom') : [] as $reference) {
                if (! isset($members[$bundle['references'][$reference] ?? '']["Observation/{$id}"])) {
                    $this->refuseReference($resource);
                }
            }
        }

        return $panels;
    }

    /**
     * @param  array{keys: list<string>, birthDate: string|null}  $named
     */
    private function knownPatient(string $systemId, array $named, string $externalId): Patient
    {
        $patientIds = ExternalPatientMapping::query()->where(['external_system_id' => $systemId, 'status' => ExternalPatientMapping::VERIFIED])
            ->whereIn('external_patient_key', $named['keys'])->distinct()->pluck('patient_id');
        if ($patientIds->count() > 1) {
            throw new FhirException(ExchangeErrorCode::PatientMismatch, 'Patient', $externalId); // The two numbers name two people.
        }
        $patient = Patient::query()->whereKey($patientIds->first())->where('status', 'active')->lockForUpdate()->first();
        if ($patient === null) {
            throw new FhirException(ExchangeErrorCode::PatientNotMapped, 'Patient', $externalId);
        }
        // A second check against a wrong mapping. Without a birth date on both sides it cannot be made.
        if ($patient->birth_date !== null && $patient->birth_date->toDateString() !== $named['birthDate']) {
            throw new FhirException(ExchangeErrorCode::PatientMismatch, 'Patient', $externalId);
        }

        return $patient;
    }

    /**
     * Saves one entry with its record and its origin. A resource that is already here is not written again.
     *
     * @param  array<array-key, mixed>  $resource
     * @param  array<string, array<array-key, mixed>>  $parts  Other resources that belong to this one.
     * @return Outcome
     */
    private function store(IntegrationConnection $connection, Exchange $exchange, Patient $patient, array $resource, ClinicalEntry $entry, array $parts = []): array
    {
        $type = $this->type($resource);
        $externalId = $this->externalId($resource);
        $meta = $resource['meta'] ?? null;
        $version = is_array($meta) && is_string($meta['versionId'] ?? null) ? $meta['versionId'] : '1';
        if (preg_match('/^[A-Za-z0-9\-.]{1,64}$/D', $version) !== 1) {
            throw new FhirException(ExchangeErrorCode::InvalidValue, $type, $externalId);
        }
        if (! $this->consents->workspaceMayWrite($patient->id, $connection->workspace_id, $entry::kind())) {
            throw new FhirException(ExchangeErrorCode::ConsentMissing, $type, $externalId);
        }

        $digest = hash('sha256', json_encode($this->sorted($parts === [] ? $resource : [$resource, $parts]), JSON_THROW_ON_ERROR));
        $known = SourceRecord::query()->with('record')->where(['external_system_id' => $connection->external_system_id, 'resource_type' => $type, 'external_id' => $externalId])->get();
        $same = $known->firstWhere('external_version', $version);
        if ($same !== null) {
            if ($same->payload_digest !== $digest || $same->record?->patient_id !== $patient->id) {
                throw new FhirException(ExchangeErrorCode::VersionConflict, $type, $externalId);
            }

            return $this->outcome($resource, 'duplicate', $same->record_id);
        }
        if ($known->isNotEmpty()) {
            throw new FhirException(ExchangeErrorCode::ResourceChanged, $type, $externalId);
        }

        $record = $this->records->handleImported($patient->id, $connection->workspace_id, $entry::kind(), $this->mapper->eventAt($resource));
        $entry->record()->associate($record);
        $entry->save();
        $record->forceFill(['has_content' => true])->save();
        SourceRecord::query()->create(['external_system_id' => $connection->external_system_id, 'exchange_id' => $exchange->id, 'resource_type' => $type,
            'external_id' => $externalId, 'external_version' => $version, 'record_id' => $record->id, 'payload_digest' => $digest,
            'mapping_version' => FhirResourceMapper::VERSION, 'imported_at' => now()]);

        return $this->outcome($resource, 'created', $record->id);
    }

    /**
     * @param  array<array-key, mixed>  $resource
     * @return Outcome
     */
    private function outcome(array $resource, string $status, ?string $recordId = null): array
    {
        return ['resource_type' => $this->type($resource), 'external_id' => $this->externalId($resource), 'status' => $status, 'error_code' => null, 'record_id' => $recordId];
    }

    /**
     * @param  array<array-key, mixed>  $resource
     */
    private function refuseReference(array $resource): never
    {
        throw new FhirException(ExchangeErrorCode::InvalidReference, $this->type($resource), $this->externalId($resource));
    }

    /**
     * @param  array<array-key, mixed>  $resource
     */
    private function type(array $resource): string
    {
        return is_string($resource['resourceType'] ?? null) ? $resource['resourceType'] : 'Bundle';
    }

    /**
     * @param  array<array-key, mixed>  $resource
     */
    private function externalId(array $resource): string
    {
        return is_string($resource['id'] ?? null) ? $resource['id'] : throw new FhirException(ExchangeErrorCode::InvalidBundle);
    }

    /**
     * The order of the fields means nothing in JSON, so it must not look like a change.
     *
     * @param  array<array-key, mixed>  $value
     * @return array<array-key, mixed>
     */
    private function sorted(array $value): array
    {
        if (! array_is_list($value)) {
            ksort($value);
        }

        return array_map(fn (mixed $child): mixed => is_array($child) ? $this->sorted($child) : $child, $value);
    }
}
