<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareFacilities\Models;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $healthcare_organization_id
 * @property string $name
 * @property string $slug
 * @property string|null $city
 * @property string|null $district
 * @property string|null $address
 * @property string $status
 * @property int $version
 */
class HealthcareFacility extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['healthcare_organization_id', 'name', 'slug', 'city', 'district', 'address', 'status', 'phone', 'opening_hours', 'open_24_hours', 'area_id', 'email', 'website_url', 'latitude', 'longitude', 'dghs_facility_code', 'license_number', 'license_expires_on'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'opening_hours' => 'array',
            'open_24_hours' => 'boolean',
            'latitude' => 'decimal:6',
            'longitude' => 'decimal:6',
            'license_expires_on' => 'date',
        ];
    }

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return BelongsTo<HealthcareOrganization, $this>
     */
    public function healthcareOrganization(): BelongsTo
    {
        return $this->belongsTo(HealthcareOrganization::class, 'healthcare_organization_id');
    }
}
