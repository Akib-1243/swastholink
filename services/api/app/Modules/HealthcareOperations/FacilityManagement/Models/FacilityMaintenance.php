<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\FacilityManagement\Models;

use App\Modules\HealthcareOperations\FacilityManagement\Enums\FacilityMaintenanceStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `facility_maintenance`.
 *
 * @property string $id
 * @property string $facility_id
 * @property string|null $equipment_id
 * @property string $title
 * @property string|null $description
 * @property string $priority
 * @property string $reported_by
 * @property string|null $assigned_to
 * @property \Illuminate\Support\Carbon|null $due_at
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property FacilityMaintenanceStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class FacilityMaintenance extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'facility_maintenance';

    protected $fillable = [
        'facility_id',
        'equipment_id',
        'title',
        'description',
        'priority',
        'reported_by',
        'assigned_to',
        'due_at',
        'completed_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'open'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'completed_at' => 'datetime',
            'version' => 'integer',
            'status' => FacilityMaintenanceStatus::class,
        ];
    }
}
