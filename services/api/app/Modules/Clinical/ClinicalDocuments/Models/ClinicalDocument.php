<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDocuments\Models;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\SharedServices\DocumentManagement\Models\Document;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One row of `document_records`: a stored document filed into a patient record.
 * The record carries the patient, workspace, consent and amendment history.
 *
 * @property string $id
 * @property string $document_id
 * @property string $record_id
 */
final class ClinicalDocument extends Model
{
    use HasUuids;

    protected $table = 'document_records';

    protected $fillable = ['document_id', 'record_id'];

    /**
     * @return BelongsTo<Document, $this>
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * @return BelongsTo<PatientRecord, $this>
     */
    public function record(): BelongsTo
    {
        return $this->belongsTo(PatientRecord::class, 'record_id');
    }
}
