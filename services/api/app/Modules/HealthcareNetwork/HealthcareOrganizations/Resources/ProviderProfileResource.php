<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Resources;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin HealthcareOrganization
 */
final class ProviderProfileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var HealthcareOrganization $profile */
        $profile = $this->resource;

        return [
            'id' => $profile->id,
            'organizationId' => $profile->organization_id,
            'name' => $profile->organization?->name,
            'slug' => $profile->organization?->slug,
            'organizationType' => $profile->organization_type,
            'publicationStatus' => $profile->publication_status,
            'version' => $profile->version,
        ];
    }
}
