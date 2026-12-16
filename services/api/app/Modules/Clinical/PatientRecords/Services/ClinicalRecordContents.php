<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Services;

use App\Modules\Clinical\Allergies\Models\Allergy;
use App\Modules\Clinical\Allergies\Resources\AllergyResource;
use App\Modules\Clinical\CarePlans\Models\CarePlan;
use App\Modules\Clinical\CarePlans\Resources\CarePlanResource;
use App\Modules\Clinical\ClinicalNotes\Models\ClinicalNote;
use App\Modules\Clinical\ClinicalNotes\Resources\ClinicalNoteResource;
use App\Modules\Clinical\Conditions\Models\Condition;
use App\Modules\Clinical\Conditions\Resources\ConditionResource;
use App\Modules\Clinical\Diagnoses\Models\Diagnosis;
use App\Modules\Clinical\Diagnoses\Resources\DiagnosisResource;
use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\Encounters\Resources\EncounterResource;
use App\Modules\Clinical\Immunizations\Models\Immunization;
use App\Modules\Clinical\Immunizations\Resources\ImmunizationResource;
use App\Modules\Clinical\Observations\Models\Observation;
use App\Modules\Clinical\Observations\Resources\ObservationResource;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;
use App\Modules\Clinical\Procedures\Models\Procedure;
use App\Modules\Clinical\Procedures\Resources\ProcedureResource;
use App\Modules\Clinical\Referrals\Models\Referral;
use App\Modules\Clinical\Referrals\Resources\ReferralResource;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\Diagnostics\DiagnosticResults\Resources\DiagnosticReportResource;
use App\Modules\MedicationManagement\MedicationReconciliation\Models\MedicationReconciliation;
use App\Modules\MedicationManagement\MedicationReconciliation\Resources\MedicationReconciliationResource;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\MedicationManagement\Prescriptions\Resources\PrescriptionResource;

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
            [$model, $resource] = $this->source(ClinicalRecordKind::from($kind));
            foreach ($model->newQuery()->whereIn('record_id', array_keys($group))->get() as $entry) {
                $group[$entry->record_id]->content = ['id' => $entry->id, ...(new $resource($entry))->content()];
            }
        }
    }

    /**
     * @return array{ClinicalEntry, class-string<ClinicalEntryResource>}
     */
    private function source(ClinicalRecordKind $kind): array
    {
        return match ($kind) {
            ClinicalRecordKind::Encounter => [new Encounter, EncounterResource::class],
            ClinicalRecordKind::ClinicalNote => [new ClinicalNote, ClinicalNoteResource::class],
            ClinicalRecordKind::Diagnosis => [new Diagnosis, DiagnosisResource::class],
            ClinicalRecordKind::Allergy => [new Allergy, AllergyResource::class],
            ClinicalRecordKind::Observation => [new Observation, ObservationResource::class],
            ClinicalRecordKind::DiagnosticReport => [new DiagnosticReport, DiagnosticReportResource::class],
            ClinicalRecordKind::Prescription => [new Prescription, PrescriptionResource::class],
            ClinicalRecordKind::Condition => [new Condition, ConditionResource::class],
            ClinicalRecordKind::Procedure => [new Procedure, ProcedureResource::class],
            ClinicalRecordKind::Immunization => [new Immunization, ImmunizationResource::class],
            ClinicalRecordKind::CarePlan => [new CarePlan, CarePlanResource::class],
            ClinicalRecordKind::Referral => [new Referral, ReferralResource::class],
            ClinicalRecordKind::MedicationReconciliation => [new MedicationReconciliation, MedicationReconciliationResource::class],
        };
    }
}
