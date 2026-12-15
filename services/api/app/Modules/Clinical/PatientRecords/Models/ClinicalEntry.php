<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The medical content of one patient record. The record holds the patient, workspace, author,
 * time, status and version, so every kind of content follows the same rules.
 *
 * @property string $id
 * @property string $record_id
 */
abstract class ClinicalEntry extends Model
{
    use HasUuids;

    public const array SHOWN_WITH = ['record.patient', 'record.workspace', 'record.author.professional', 'record.source.system'];

    abstract public static function kind(): ClinicalRecordKind;

    /**
     * @return BelongsTo<PatientRecord, $this>
     */
    public function record(): BelongsTo
    {
        return $this->belongsTo(PatientRecord::class, 'record_id');
    }
}
