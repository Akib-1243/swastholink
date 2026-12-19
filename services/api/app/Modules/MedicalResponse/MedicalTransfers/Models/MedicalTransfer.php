<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransfers\Models;

use App\Modules\MedicalResponse\MedicalTransfers\Enums\MedicalTransferStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `medical_transfers`.
 *
 * @property string $id
 * @property string|null $response_id
 * @property string $patient_id
 * @property string $requested_by
 * @property string|null $origin_facility_id
 * @property string $destination_facility_id
 * @property string|null $stay_id
 * @property string $urgency
 * @property string|null $accepted_by
 * @property \Illuminate\Support\Carbon|null $accepted_at
 * @property MedicalTransferStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class MedicalTransfer extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'medical_transfers';

    protected $fillable = [
        'response_id',
        'patient_id',
        'requested_by',
        'origin_facility_id',
        'destination_facility_id',
        'stay_id',
        'urgency',
        'accepted_by',
        'accepted_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'requested'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'accepted_at' => 'datetime',
            'version' => 'integer',
            'status' => MedicalTransferStatus::class,
        ];
    }
}
