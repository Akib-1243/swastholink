<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Resources;

use App\Modules\Platform\Memberships\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Membership
 */
final class MembershipResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Membership $membership */
        $membership = $this->resource;

        return [
            'id' => $membership->id,
            'workspaceId' => $membership->workspace_id,
            'organizationId' => $membership->workspace?->organization_id,
            'workspaceName' => $membership->workspace !== null ? $membership->workspace->name : '',
            'userId' => (string) $membership->user_id,
            'status' => $membership->status,
            'roles' => $membership->roles->pluck('code')->values()->all(),
        ];
    }
}
