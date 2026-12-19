<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Conditions\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Support\Carbon;

/**
 * A long-term problem of the patient. A diagnosis belongs to one visit; a condition stays on the problem list.
 *
 * @property string|null $code_system
 * @property string|null $code
 * @property string $display
 * @property Carbon|null $onset_on
 * @property Carbon|null $resolved_on
 * @property ClinicalStatus $clinical_status
 */
final class Condition extends ClinicalEntry
{
    protected $table = 'conditions';

    protected $fillable = ['code_system', 'code', 'display', 'onset_on', 'resolved_on', 'clinical_status', 'category', 'severity'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['onset_on' => 'date', 'resolved_on' => 'date', 'clinical_status' => ClinicalStatus::class, 'note_encrypted' => 'encrypted'];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Condition;
    }
}
