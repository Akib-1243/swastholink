<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Providers\Resources;

use App\Modules\HealthcareNetwork\Providers\Models\ProviderProfile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ProviderProfile
 */
final class ProviderProfileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ProviderProfile $profile */
        $profile = $this->resource;

        return [
            'id' => $profile->id,
            'workspaceId' => $profile->workspace_id,
            'publicName' => $profile->public_name,
            'slug' => $profile->slug,
            'summary' => $profile->summary,
            'publicationStatus' => $profile->publication_status->value,
            'version' => $profile->version,
        ];
    }
}
