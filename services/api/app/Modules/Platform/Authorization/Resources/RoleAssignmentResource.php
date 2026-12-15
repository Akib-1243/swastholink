<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Resources;

use App\Modules\Platform\Authorization\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * One role a person holds. The workspace is null for a platform role.
 *
 * @property-read array{role: Role, workspaceId: string|null, workspaceName: string|null} $resource
 */
final class RoleAssignmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'roleCode' => $this->resource['role']->code,
            'roleName' => $this->resource['role']->name,
            'scope' => $this->resource['role']->scope,
            'workspaceId' => $this->resource['workspaceId'],
            'workspaceName' => $this->resource['workspaceName'],
        ];
    }
}
