<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\AdmissionManagement\Models;

use App\Modules\HealthcareOperations\AdmissionManagement\Enums\AdmissionRequestStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A request to admit a patient to a hospital.
 *
 * The request belongs to a workspace, so only the people who work in that
 * workspace may act on it.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $workspace_id
 * @property string $requested_by
 * @property string $ward_type
 * @property string $priority
 * @property string|null $reason
 * @property \Illuminate\Support\Carbon|null $wanted_on
 * @property string|null $stay_id
 * @property string|null $decided_by
 * @property AdmissionRequestStatus $status
 * @property int $version
 */
final class AdmissionRequest extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['patient_id', 'workspace_id', 'requested_by', 'ward_type', 'priority',
        'reason', 'wanted_on', 'stay_id', 'decided_by', 'status'];

    protected $attributes = ['status' => 'requested', 'priority' => 'planned', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'wanted_on' => 'immutable_date',
            'status' => AdmissionRequestStatus::class,
        ];
    }
}
