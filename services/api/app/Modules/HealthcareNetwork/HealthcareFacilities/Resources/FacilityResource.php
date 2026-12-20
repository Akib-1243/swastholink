<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareFacilities\Resources;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin HealthcareFacility
 */
final class FacilityResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var HealthcareFacility $facility */
        $facility = $this->resource;

        return [
            'id' => $facility->id,
            'healthcareOrganizationId' => $facility->healthcare_organization_id,
            'name' => $facility->name,
            'slug' => $facility->slug,
            'city' => $facility->city,
            'district' => $facility->district,
            'address' => $facility->address,
            'phone' => $facility->phone,
            'openingHours' => $facility->opening_hours ?? [],
            'open24Hours' => (bool) $facility->open_24_hours,
            'latitude' => $facility->latitude === null ? null : (float) $facility->latitude,
            'longitude' => $facility->longitude === null ? null : (float) $facility->longitude,
            'status' => $facility->status,
            'version' => $facility->version,
        ];
    }
}
