<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Models;

use App\Modules\HealthcareOperations\OperatingRoomManagement\Enums\OperatingRoomStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A room where operations are performed.
 *
 * The room belongs to a facility, so only the people who work in that facility
 * may act on it.
 *
 * @property string $id
 * @property string $facility_id
 * @property string $code
 * @property string $name
 * @property OperatingRoomStatus $status
 * @property int $version
 */
final class OperatingRoom extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['facility_id', 'code', 'name', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => OperatingRoomStatus::class];
    }
}
