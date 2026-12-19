<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BedManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A patient in a bed for a period of time.
 *
 * A bed is not stored as occupied. That comes from the open assignment, so the
 * two can never disagree.
 *
 * @property string $id
 * @property string $bed_id
 * @property string $stay_id
 * @property string $assigned_by
 * @property \Illuminate\Support\Carbon $starts_at
 * @property \Illuminate\Support\Carbon|null $ends_at
 * @property int $version
 */
final class BedAssignment extends Model
{
    use HasUuids;

    protected $fillable = ['bed_id', 'stay_id', 'assigned_by', 'starts_at', 'ends_at'];

    protected $attributes = ['version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
        ];
    }
}
