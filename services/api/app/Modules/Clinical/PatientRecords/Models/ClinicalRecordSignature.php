<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Models;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One clinician's signature on one version of a clinical record.
 *
 * Rows are never changed. `content_hash` is the SHA-256 of the record as
 * signed, so a later edit cannot pass as the signed version.
 *
 * @property string $id
 * @property string $record_id
 * @property string $signed_by
 * @property int $record_version
 * @property string $content_hash
 * @property Carbon $signed_at
 * @property Carbon|null $created_at
 */
final class ClinicalRecordSignature extends Model
{
    use HasUuids;

    public const UPDATED_AT = null;

    protected $fillable = ['record_id', 'signed_by', 'record_version', 'content_hash', 'signed_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'record_version' => 'integer',
            'signed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<PatientRecord, $this>
     */
    public function record(): BelongsTo
    {
        return $this->belongsTo(PatientRecord::class, 'record_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function signer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signed_by');
    }
}
