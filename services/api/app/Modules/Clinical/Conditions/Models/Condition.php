<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Conditions\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;

/**
 * A long-standing problem the patient has, such as asthma or diabetes.
 *
 * @property string $display
 * @property ClinicalStatus $clinical_status
 * @property string|null $coding_system
 * @property string|null $code
 * @property string|null $onset_date
 * @property string|null $note
 */
final class Condition extends ClinicalEntry
{
    protected $table = 'conditions';

    protected $fillable = ['display', 'clinical_status', 'coding_system', 'code', 'onset_date', 'note'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['clinical_status' => ClinicalStatus::class];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Condition;
    }
}
