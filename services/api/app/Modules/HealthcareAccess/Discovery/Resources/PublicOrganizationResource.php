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
            'summary' => $organization->summary,
            // Selected by the discovery query; a picture that is not published has no URL.
            'logoUrl' => $organization->logo_version === null
                ? null : '/api/v1/media/'.$organization->logo_media_id.'?v='.$organization->logo_version,
            'coverUrl' => $organization->cover_version === null
                ? null : '/api/v1/media/'.$organization->cover_media_id.'?v='.$organization->cover_version,
            'facilities' => $organization->facilities->map(fn (HealthcareFacility $facility): array => [
                'name' => $facility->name,
                'city' => $facility->city,
                'district' => $facility->district,
                'address' => $facility->address,
            ])->values()->all(),
        ];
    }
}
