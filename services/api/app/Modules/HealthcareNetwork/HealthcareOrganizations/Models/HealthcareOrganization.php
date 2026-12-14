<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Models;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Shared\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $organization_id
 * @property string $organization_type
 * @property string $publication_status
 */
class HealthcareOrganization extends Model
{
    use BelongsToOrganization, HasUuids;

    protected $fillable = ['organization_id', 'organization_type', 'publication_status'];

    /**
     * @return BelongsTo<Organization, $this>
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    /**
     * @return HasMany<HealthcareFacility, $this>
     */
    public function facilities(): HasMany
    {
        return $this->hasMany(HealthcareFacility::class, 'healthcare_organization_id');
    }
}
