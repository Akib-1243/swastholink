<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Resources;

use App\Modules\Platform\Memberships\Enums\InvitationStatus;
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
        $status = $invitation->status();

        return [
            'id' => $invitation->id,
            'workspaceId' => $invitation->workspace_id,
            'invitedBy' => $invitation->inviter?->name,
            'status' => $status->value,
            'createdAt' => $invitation->created_at?->toIso8601ZuluString(),
            'expiresAt' => $invitation->expires_at->toIso8601ZuluString(),
            'acceptedAt' => $invitation->accepted_at?->toIso8601ZuluString(),
            'revokedAt' => $status === InvitationStatus::Revoked ? $invitation->revoked_at?->toIso8601ZuluString() : null,
        ];
    }
}
