<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Procedures\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;

/**
 * Something that was done to the patient.
 *
 * @property string $display
 * @property ClinicalStatus $clinical_status
 * @property string|null $coding_system
 * @property string|null $code
 * @property string|null $note
 */
final class Procedure extends ClinicalEntry
{
    protected $table = 'procedures';

    protected $fillable = ['display', 'clinical_status', 'coding_system', 'code', 'note'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['clinical_status' => ClinicalStatus::class];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Procedure;
    }
}
