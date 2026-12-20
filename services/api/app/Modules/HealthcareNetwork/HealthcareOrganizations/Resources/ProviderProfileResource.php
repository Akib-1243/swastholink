<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Resources;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Workspaces\Models\Workspace;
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
            'summary' => $profile->summary,
            'ambulanceAvailable' => (bool) $profile->ambulance_available,
            'version' => $profile->version,
            // What a patient connects to or shares records with.
            'workspaces' => $profile->organization?->workspaces->where('status', 'active')->sortBy('name')
                ->map(fn (Workspace $workspace): array => ['id' => $workspace->id, 'name' => $workspace->name])->values()->all() ?? [],
        ];
    }
}
