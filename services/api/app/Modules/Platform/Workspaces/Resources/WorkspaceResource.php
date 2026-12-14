<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Resources;

use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Workspace
 */
final class WorkspaceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Workspace $ws */
        $ws = $this->resource;

        return [
            'id' => $ws->id,
            'name' => $ws->name,
            'status' => $ws->status,
            'organizationId' => $ws->organization_id,
        ];
    }
}
