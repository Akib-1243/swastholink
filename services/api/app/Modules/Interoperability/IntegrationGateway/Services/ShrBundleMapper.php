<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Services;

use App\Modules\Clinical\Observations\Models\Observation;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Diagnostics\DiagnosticResults\Enums\DiagnosticResultStatus;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;

/**
 * Maps a patient and one workspace's records to an outbound FHIR R4 Bundle for the Shared Health Record (gap G-20).
 *
 * The bundle is a `collection` of the Patient, the final observations and the final diagnostic reports (written
 * for the Bangladesh Core FHIR IG). It lives only in the request that sends it and is never stored: the
 * submission keeps its digest and size. National identifiers (NID, BRN, health id) are left out until DGHS
 * onboarding agrees an identifier policy.
 */
final class ShrBundleMapper
{
    /** Internal code system name => FHIR system URI. */
    private const array CODE_SYSTEMS = ['loinc' => 'http://loinc.org', 'snomed-ct' => 'http://snomed.info/sct'];

    private const string UCUM = 'http://unitsofmeasure.org';

    /**
     * @return array<string, mixed> the FHIR Bundle
     */
    public function bundle(Patient $patient, string $workspaceId): array
    {
        $records = PatientRecord::query()
            ->where('patient_id', $patient->id)
            ->where('workspace_id', $workspaceId)
            ->whereIn('record_kind', [ClinicalRecordKind::Observation->value, ClinicalRecordKind::DiagnosticReport->value])
            ->where('status', '!=', ClinicalRecordStatus::EnteredInError->value)
            ->orderBy('event_at')->orderBy('id')
            ->get()
            ->keyBy('id');

        $observations = Observation::query()->whereIn('record_id', $records->keys()->all())->get()->keyBy('record_id');
        $reports = DiagnosticReport::query()->whereIn('record_id', $records->keys()->all())->get()->keyBy('record_id');

        $entries = [['fullUrl' => 'urn:uuid:'.$patient->id, 'resource' => $this->patientResource($patient)]];

        // Observations come first: a report refers to them.
        $observationRecords = [];
        foreach ($records as $recordId => $record) {
            $observation = $observations->get($recordId);
            if ($observation === null) {
                continue;
            }
            $observationRecords[$observation->id] = (string) $recordId;
            $entries[] = ['fullUrl' => 'urn:uuid:'.$recordId, 'resource' => $this->observationResource($observation, $record, $patient)];
        }

        foreach ($records as $recordId => $record) {
            $report = $reports->get($recordId);
            if ($report === null || $report->report_status !== DiagnosticResultStatus::Final) {
                continue;
            }
            $results = [];
            foreach ($report->items as $item) {
                $linked = $observationRecords[$item->observation_id] ?? null;
                if ($linked !== null) {
                    $results[] = ['reference' => 'Observation/'.$linked];
                }
            }
            $entries[] = ['fullUrl' => 'urn:uuid:'.$recordId, 'resource' => $this->reportResource($report, $record, $patient, $results)];
        }

        return [
            'resourceType' => 'Bundle',
            'type' => 'collection',
            'timestamp' => now()->toIso8601ZuluString(),
            'entry' => $entries,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function patientResource(Patient $patient): array
    {
        $resource = [
            'resourceType' => 'Patient',
            'id' => $patient->id,
            'identifier' => [['system' => 'urn:swastholink:patient', 'value' => $patient->id]],
            'name' => [['text' => $patient->display_name]],
        ];
        if ($patient->administrative_gender !== null) {
            $resource['gender'] = $patient->administrative_gender;
        }
        if ($patient->birth_date !== null) {
            $resource['birthDate'] = $patient->birth_date->toDateString();
        }

        return $resource;
    }

    /**
     * @return array<string, mixed>
     */
    private function observationResource(Observation $observation, PatientRecord $record, Patient $patient): array
    {
        $resource = [
            'resourceType' => 'Observation',
            'id' => $record->id,
            'status' => 'final',
            'code' => $this->code($observation->code_system, $observation->code, $observation->display),
            'subject' => ['reference' => 'Patient/'.$patient->id],
            'effectiveDateTime' => $record->event_at->toIso8601ZuluString(),
        ];

        if ($observation->value_kind === 'numeric') {
            $quantity = ['value' => (float) $observation->value_numeric];
            if ($observation->unit !== null) {
                $quantity['unit'] = $observation->unit;
            }
            if ($observation->unit_system === 'ucum') {
                $quantity['system'] = self::UCUM;
            }
            if ($observation->unit_code !== null) {
                $quantity['code'] = $observation->unit_code;
            }
            $resource['valueQuantity'] = $quantity;
        } elseif ($observation->value_kind === 'boolean') {
            $resource['valueBoolean'] = (bool) $observation->value_boolean;
        } else {
            $resource['valueString'] = (string) $observation->value_text;
        }

        if ($observation->interpretation !== null) {
            $resource['interpretation'] = [['text' => $observation->interpretation]];
        }
        if ($observation->reference_range !== null) {
            $resource['referenceRange'] = [['text' => $observation->reference_range]];
        }

        return $resource;
    }

    /**
     * @param  list<array{reference: string}>  $results
     * @return array<string, mixed>
     */
    private function reportResource(DiagnosticReport $report, PatientRecord $record, Patient $patient, array $results): array
    {
        $resource = [
            'resourceType' => 'DiagnosticReport',
            'id' => $record->id,
            'status' => 'final',
            'code' => ['text' => $report->title],
            'subject' => ['reference' => 'Patient/'.$patient->id],
            'effectiveDateTime' => $record->event_at->toIso8601ZuluString(),
        ];
        if ($report->issued_at !== null) {
            $resource['issued'] = $report->issued_at->toIso8601ZuluString();
        }
        if ($report->conclusion !== null) {
            $resource['conclusion'] = $report->conclusion;
        }
        if ($results !== []) {
            $resource['result'] = $results;
        }

        return $resource;
    }

    /**
     * @return array<string, mixed>
     */
    private function code(?string $system, ?string $code, string $display): array
    {
        $uri = $system === null ? null : (self::CODE_SYSTEMS[$system] ?? null);
        if ($uri === null || $code === null) {
            return ['text' => $display];
        }

        return ['coding' => [['system' => $uri, 'code' => $code, 'display' => $display]], 'text' => $display];
    }
}
