<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EquipmentManagement\Models;

use App\Modules\HealthcareOperations\EquipmentManagement\Enums\EquipmentAssetStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `equipment_assets`.
 *
 * @property string $id
 * @property string $facility_id
 * @property string|null $department_id
 * @property string $asset_code
 * @property string $name
 * @property string $equipment_type
 * @property string|null $serial_number
 * @property \Illuminate\Support\Carbon|null $purchased_on
 * @property \Illuminate\Support\Carbon|null $next_service_on
 * @property EquipmentAssetStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class EquipmentAsset extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'equipment_assets';

    protected $fillable = [
        'facility_id',
        'department_id',
        'asset_code',
        'name',
        'equipment_type',
        'serial_number',
        'purchased_on',
        'next_service_on',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'in_use'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'purchased_on' => 'date',
            'next_service_on' => 'date',
            'version' => 'integer',
            'status' => EquipmentAssetStatus::class,
        ];
    }
}
