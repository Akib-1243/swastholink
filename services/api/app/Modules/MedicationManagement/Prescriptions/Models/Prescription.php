<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;

/**
 * @property string $medication
 * @property string $instructions
 * @property bool $cancelled
 */
final class Prescription extends ClinicalEntry
{
    protected $fillable = ['medication', 'instructions', 'cancelled'];

    protected $attributes = ['cancelled' => false];

    protected $casts = ['cancelled' => 'boolean'];

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Prescription;
    }
}
