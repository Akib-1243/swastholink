<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\FleetManagement\Models;

use App\Modules\MedicalResponse\FleetManagement\Enums\FleetVehicleStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `fleet_vehicles`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $vehicle_code
 * @property string $registration_number
 * @property string $vehicle_type
 * @property \Illuminate\Support\Carbon|null $license_expires_on
 * @property FleetVehicleStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class FleetVehicle extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'fleet_vehicles';

    protected $fillable = [
        'workspace_id',
        'vehicle_code',
        'registration_number',
        'vehicle_type',
        'license_expires_on',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'ready'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'license_expires_on' => 'date',
            'version' => 'integer',
            'status' => FleetVehicleStatus::class,
        ];
    }
}
