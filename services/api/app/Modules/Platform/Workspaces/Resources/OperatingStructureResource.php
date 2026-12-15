<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Resources;

use App\Modules\Platform\Organizations\Resources\DepartmentResource;
use App\Modules\Platform\Organizations\Resources\OrganizationResource;
use App\Modules\Platform\Workspaces\Models\OperatingStructure;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin OperatingStructure
 */
final class OperatingStructureResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var OperatingStructure $structure */
        $structure = $this->resource;

        return [
            'organization' => $structure->organization === null ? null : (new OrganizationResource($structure->organization))->resolve($request),
            'workspaces' => $structure->workspaces->map(static fn (Workspace $workspace): array => [
                'id' => $workspace->id,
                'name' => $workspace->name,
                'status' => $workspace->status,
                'memberCount' => (int) $workspace->getAttribute('memberships_count'),
                'isCurrent' => $workspace->id === $structure->workspace->id,
            ])->all(),
            'departments' => DepartmentResource::collection($structure->departments)->resolve($request),
        ];
    }
}
