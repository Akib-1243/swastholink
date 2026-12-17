<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Models;

use App\Modules\HealthcareOperations\BloodServices\Enums\BloodUnitStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A unit of blood collected for transfusion.
 *
 * The unit belongs to a workspace, so only the people who work in that
 * workspace may act on it.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $unit_code
 * @property string $component
 * @property string $blood_group
 * @property string $rh
 * @property \Illuminate\Support\Carbon $collected_at
 * @property \Illuminate\Support\Carbon $expires_at
 * @property string $screening_status
 * @property BloodUnitStatus $status
 * @property int $version
 */
final class BloodUnit extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['workspace_id', 'unit_code', 'component', 'blood_group', 'rh',
        'collected_at', 'expires_at', 'screening_status', 'status'];

    protected $attributes = ['status' => 'quarantine', 'screening_status' => 'pending', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'collected_at' => 'immutable_datetime',
            'expires_at' => 'immutable_datetime',
            'status' => BloodUnitStatus::class,
        ];
    }
}
