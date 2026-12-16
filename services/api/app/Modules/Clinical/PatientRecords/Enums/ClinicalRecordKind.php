<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Enums;

/** What a record holds. Patients choose these kinds when they give consent. */
enum ClinicalRecordKind: string
{
    case Encounter = 'encounter';
    case ClinicalNote = 'clinical_note';
    case Diagnosis = 'diagnosis';
    case Allergy = 'allergy';
    case Observation = 'observation';
    case DiagnosticReport = 'diagnostic_report';
    case Prescription = 'prescription';
    case Condition = 'condition';
    case Procedure = 'procedure';
    case Immunization = 'immunization';
    case CarePlan = 'care_plan';
    case Referral = 'referral';
    case MedicationReconciliation = 'medication_reconciliation';
}
