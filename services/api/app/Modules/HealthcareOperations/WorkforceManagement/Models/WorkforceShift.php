<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WorkforceManagement\Models;

use App\Modules\HealthcareOperations\WorkforceManagement\Enums\WorkforceShiftStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `workforce_shifts`.
 *
 * @property string $id
 * @property string $membership_id
 * @property string|null $department_id
 * @property \Illuminate\Support\Carbon $starts_at
 * @property \Illuminate\Support\Carbon $ends_at
 * @property string $shift_type
 * @property WorkforceShiftStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class WorkforceShift extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'workforce_shifts';

    protected $fillable = [
        'membership_id',
        'department_id',
        'starts_at',
        'ends_at',
        'shift_type',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'planned'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'version' => 'integer',
            'status' => WorkforceShiftStatus::class,
        ];
    }
}
