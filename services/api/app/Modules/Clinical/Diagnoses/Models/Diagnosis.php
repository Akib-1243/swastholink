<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Diagnoses\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;

/**
 * A condition a clinician named for the patient. The code is optional; the words are not.
 *
 * @property string|null $encounter_id
 * @property string|null $coding_system
 * @property string|null $code
 * @property string $display
 * @property ClinicalStatus $clinical_status
 */
final class Diagnosis extends ClinicalEntry
{
    protected $table = 'diagnoses';

    protected $fillable = ['encounter_id', 'coding_system', 'code', 'display', 'clinical_status'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['clinical_status' => ClinicalStatus::class];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Diagnosis;
    }
}
