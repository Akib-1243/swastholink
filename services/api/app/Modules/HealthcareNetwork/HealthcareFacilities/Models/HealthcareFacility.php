<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareFacilities\Models;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $healthcare_organization_id
 * @property string $name
 * @property string|null $city
 * @property string $status
 */
class HealthcareFacility extends Model
{
    use HasUuids;

    protected $fillable = ['healthcare_organization_id', 'name', 'city', 'status'];

    /**
     * @return BelongsTo<HealthcareOrganization, $this>
     */
    public function healthcareOrganization(): BelongsTo
    {
        return $this->belongsTo(HealthcareOrganization::class, 'healthcare_organization_id');
    }
}
