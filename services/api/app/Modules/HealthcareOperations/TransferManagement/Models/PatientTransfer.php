<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\TransferManagement\Models;

use App\Modules\HealthcareOperations\TransferManagement\Enums\PatientTransferStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * The move of a patient from one ward to another.
 *
 * The transfer belongs to the stay that is moving, and through it to the
 * workspace where the patient is.
 *
 * @property string $id
 * @property string $stay_id
 * @property string|null $from_ward_id
 * @property string $to_ward_id
 * @property string|null $to_bed_id
 * @property string $requested_by
 * @property int|null $accepted_by
 * @property \Illuminate\Support\Carbon|null $transferred_at
 * @property string|null $reason
 * @property PatientTransferStatus $status
 * @property int $version
 */
final class PatientTransfer extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['stay_id', 'from_ward_id', 'to_ward_id', 'to_bed_id', 'requested_by',
        'accepted_by', 'transferred_at', 'reason', 'status'];

    protected $attributes = ['status' => 'requested', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'transferred_at' => 'immutable_datetime',
            'status' => PatientTransferStatus::class,
        ];
    }
}
