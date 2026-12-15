<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Resources;

use App\Modules\Platform\Memberships\Models\OrganizationInvitation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The invited address is stored only as a digest, so it cannot be returned.
 *
 * @mixin OrganizationInvitation
 */
final class InvitationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var OrganizationInvitation $invitation */
        $invitation = $this->resource;

        return [
            'id' => $invitation->id,
            'workspaceId' => $invitation->workspace_id,
            'invitedBy' => $invitation->inviter?->name,
            'createdAt' => $invitation->created_at?->toIso8601ZuluString(),
            'expiresAt' => $invitation->expires_at->toIso8601ZuluString(),
        ];
    }
}
