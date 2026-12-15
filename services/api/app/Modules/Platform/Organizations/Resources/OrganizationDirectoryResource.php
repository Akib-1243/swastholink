<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Resources;

use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The administrative view: standing and structure only, no members or patient data.
 *
 * @mixin Organization
 */
final class OrganizationDirectoryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Organization $organization */
        $organization = $this->resource;

        return [
            'id' => $organization->id,
            'name' => $organization->name,
            'slug' => $organization->slug,
            'status' => $organization->status,
            'organizationType' => $organization->healthcareOrganization?->organization_type,
            'verificationStatus' => $organization->getAttribute('verification_status'),
            'workspaceCount' => (int) $organization->getAttribute('workspaces_count'),
            'createdAt' => $organization->created_at?->toIso8601ZuluString(),
            'workspaces' => $this->whenLoaded('workspaces', fn () => $organization->workspaces
                ->map(static fn (Workspace $workspace): array => [
                    'id' => $workspace->id, 'name' => $workspace->name, 'status' => $workspace->status,
                ])->all()),
        ];
    }
}
