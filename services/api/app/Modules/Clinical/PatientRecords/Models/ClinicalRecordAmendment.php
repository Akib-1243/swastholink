<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Models;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * What a record said before it was corrected. Rows are never changed.
 *
 * @property string $id
 * @property string $record_id
 * @property string $amended_by
 * @property string $reason_code
 * @property Carbon $previous_event_at
 * @property string $previous_status
 * @property array<string, mixed>|null $previous_content
 * @property Carbon $amended_at
 */
final class ClinicalRecordAmendment extends Model
{
    use HasUuids;

    public const array REASONS = ['wrong_time', 'wrong_patient', 'duplicate', 'incorrect_entry', 'additional_information', 'status_change'];

    public $timestamps = false;

    protected $table = 'patient_record_amendments';

    protected $fillable = ['amended_by', 'reason_code', 'previous_event_at', 'previous_status', 'previous_content', 'amended_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['previous_event_at' => 'datetime', 'previous_content' => 'array', 'amended_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'amended_by');
    }
}
