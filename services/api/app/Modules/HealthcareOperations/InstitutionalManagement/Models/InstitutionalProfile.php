<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InstitutionalManagement\Models;

use App\Modules\HealthcareOperations\InstitutionalManagement\Enums\InstitutionalProfileStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `institutional_profiles`.
 *
 * @property string $id
 * @property string $organization_id
 * @property string $institution_code
 * @property string $ownership
 * @property int|null $licensed_beds
 * @property bool $emergency_available
 * @property InstitutionalProfileStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class InstitutionalProfile extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'institutional_profiles';

    protected $fillable = [
        'organization_id',
        'institution_code',
        'ownership',
        'licensed_beds',
        'emergency_available',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'active', 'emergency_available' => false];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'licensed_beds' => 'integer',
            'emergency_available' => 'boolean',
            'version' => 'integer',
            'status' => InstitutionalProfileStatus::class,
        ];
    }
}
