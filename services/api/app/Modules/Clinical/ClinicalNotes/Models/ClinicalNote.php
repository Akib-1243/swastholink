<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalNotes\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;

/**
 * What a clinician wrote. A correction keeps the earlier text.
 *
 * @property string|null $encounter_id
 * @property string $body
 */
final class ClinicalNote extends ClinicalEntry
{
    protected $table = 'clinical_notes';

    protected $fillable = ['encounter_id', 'body', 'note_type'];

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::ClinicalNote;
    }
}
