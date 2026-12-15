<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Services;

use App\Modules\Clinical\Allergies\Models\Allergy;
use App\Modules\Clinical\Allergies\Resources\AllergyResource;
use App\Modules\Clinical\ClinicalNotes\Models\ClinicalNote;
use App\Modules\Clinical\ClinicalNotes\Resources\ClinicalNoteResource;
use App\Modules\Clinical\Diagnoses\Models\Diagnosis;
use App\Modules\Clinical\Diagnoses\Resources\DiagnosisResource;
use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\Encounters\Resources\EncounterResource;
use App\Modules\Clinical\Observations\Models\Observation;
use App\Modules\Clinical\Observations\Resources\ObservationResource;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\Diagnostics\DiagnosticResults\Resources\DiagnosticReportResource;

/** Adds the medical content to records of different kinds, for views that show them together. */
final class ClinicalRecordContents
{
    /**
     * The caller has already checked that the reader may open these records.
     *
     * @param  iterable<PatientRecord>  $records
     */
    public function load(iterable $records): void
    {
        $byKind = [];
        foreach ($records as $record) {
            $byKind[$record->record_kind->value][$record->id] = $record;
        }

        foreach ($byKind as $kind => $group) {
            $source = $this->source(ClinicalRecordKind::from($kind));
            if ($source === null) {
                continue;
            }
            [$model, $resource] = $source;
            foreach ($model->newQuery()->whereIn('record_id', array_keys($group))->get() as $entry) {
                $group[$entry->record_id]->content = ['id' => $entry->id, ...(new $resource($entry))->content()];
            }
        }
    }

    /**
     * Null for kinds that have no module yet.
     *
     * @return array{ClinicalEntry, class-string<ClinicalEntryResource>}|null
     */
    private function source(ClinicalRecordKind $kind): ?array
    {
        return match ($kind) {
            ClinicalRecordKind::Encounter => [new Encounter, EncounterResource::class],
            ClinicalRecordKind::ClinicalNote => [new ClinicalNote, ClinicalNoteResource::class],
            ClinicalRecordKind::Diagnosis => [new Diagnosis, DiagnosisResource::class],
            ClinicalRecordKind::Allergy => [new Allergy, AllergyResource::class],
            ClinicalRecordKind::Observation => [new Observation, ObservationResource::class],
            ClinicalRecordKind::DiagnosticReport => [new DiagnosticReport, DiagnosticReportResource::class],
            default => null,
        };
    }
}
