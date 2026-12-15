<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthProfiles\Enums;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;

/** The parts of a health summary. */
enum HealthSection: string
{
    case Allergies = 'allergies';
    case Diagnoses = 'diagnoses';
    case Observations = 'observations';
    case Encounters = 'encounters';
    case Reports = 'reports';

    public function kind(): ClinicalRecordKind
    {
        return match ($this) {
            self::Allergies => ClinicalRecordKind::Allergy,
            self::Diagnoses => ClinicalRecordKind::Diagnosis,
            self::Observations => ClinicalRecordKind::Observation,
            self::Encounters => ClinicalRecordKind::Encounter,
            self::Reports => ClinicalRecordKind::DiagnosticReport,
        };
    }

    public function limit(): int
    {
        return in_array($this, [self::Encounters, self::Reports], true) ? 5 : 50;
    }
}
