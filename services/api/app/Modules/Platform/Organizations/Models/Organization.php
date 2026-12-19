<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Models;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property string $id
 * @property string $name
 * @property string $slug
 * @property string $status
 */
class Organization extends Model
{
    use HasUuids;

    protected $fillable = ['name', 'slug', 'status', 'legal_name', 'registration_number', 'trade_license_number', 'established_year', 'phone_e164', 'email', 'website_url', 'area_id', 'address_line'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'established_year' => 'integer',
        ];
    }

    /**
     * @return HasMany<Workspace, $this>
     */
    public function workspaces(): HasMany
    {
        return $this->hasMany(Workspace::class, 'organization_id');
    }

    /**
     * @return HasOne<HealthcareOrganization, $this>
     */
    public function healthcareOrganization(): HasOne
    {
        return $this->hasOne(HealthcareOrganization::class, 'organization_id');
    }
}
