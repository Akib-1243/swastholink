<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Models;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\Platform\Organizations\Enums\OrganizationType;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Shared\Concerns\BelongsToOrganization;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $organization_id
 * @property string $organization_type
 * @property string $publication_status
 * @property int $version
 */
class HealthcareOrganization extends Model
{
    use BelongsToOrganization, HasUuids, HasVersion;

    protected $fillable = ['organization_id', 'organization_type', 'publication_status', 'summary', 'logo_media_id', 'cover_media_id', 'dghs_registration_number', 'drug_license_number', 'ambulance_available'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ambulance_available' => 'boolean',
        ];
    }

    protected $attributes = ['publication_status' => 'draft', 'version' => 1];

    /**
     * The organization types that can join as a healthcare provider.
     *
     * @return list<string>
     */
    public static function types(): array
    {
        return [
            OrganizationType::Hospital->value, OrganizationType::Clinic->value, OrganizationType::DiagnosticCenter->value,
            OrganizationType::Pharmacy->value, OrganizationType::Telehealth->value,
        ];
    }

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
