<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Resources;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin HealthcareOrganization
 */
final class PublicOrganizationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var HealthcareOrganization $organization */
        $organization = $this->resource;

        return [
            'id' => $organization->id,
            'name' => $organization->organization?->name,
            'organizationType' => $organization->organization_type,
            'slug' => $organization->organization?->slug,
            'facilities' => $organization->facilities->map(fn (HealthcareFacility $facility): array => [
                'name' => $facility->name,
                'city' => $facility->city,
                'district' => $facility->district,
                'address' => $facility->address,
            ])->values()->all(),
        ];
    }
}
