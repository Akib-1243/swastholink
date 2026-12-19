<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Allergies\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;

/**
 * Something the patient reacts to. Having no entry does not mean the patient has no allergy.
 *
 * @property string $substance
 * @property string|null $reaction
 * @property string|null $criticality
 * @property ClinicalStatus $clinical_status
 */
final class Allergy extends ClinicalEntry
{
    protected $table = 'allergies';

    protected $fillable = ['substance', 'reaction', 'criticality', 'clinical_status', 'category', 'severity', 'onset_on'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['clinical_status' => ClinicalStatus::class, 'onset_on' => 'date'];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Allergy;
    }
}
