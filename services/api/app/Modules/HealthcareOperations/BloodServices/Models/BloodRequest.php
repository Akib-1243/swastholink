<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Models;

use App\Modules\HealthcareOperations\BloodServices\Enums\BloodRequestStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A request for blood for a patient.
 *
 * The request belongs to a workspace, so only the people who work in that
 * workspace may act on it.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $workspace_id
 * @property string|null $encounter_id
 * @property string|null $stay_id
 * @property string $requested_by
 * @property string $component
 * @property string $blood_group
 * @property string $rh
 * @property int $units_needed
 * @property \Illuminate\Support\Carbon $needed_at
 * @property string $urgency
 * @property BloodRequestStatus $status
 * @property int $version
 */
final class BloodRequest extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['patient_id', 'workspace_id', 'encounter_id', 'stay_id', 'requested_by',
        'component', 'blood_group', 'rh', 'units_needed', 'needed_at', 'urgency', 'status'];

    protected $attributes = ['status' => 'requested', 'urgency' => 'routine', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'needed_at' => 'immutable_datetime',
            'status' => BloodRequestStatus::class,
        ];
    }
}
