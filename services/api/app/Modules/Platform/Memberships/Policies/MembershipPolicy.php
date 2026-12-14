<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;

final class MembershipPolicy
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
    ) {}

    /**
     * Read access: the member themselves, or a scoped membership manager.
     */
    public function view(User $actor, Membership $membership): bool
    {
        if ((int) $membership->user_id === (int) $actor->id) {
            return $membership->workspace?->status === 'active'
                && ($membership->workspace->organization_id === null || $membership->workspace->organization?->status === 'active');
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $membership->workspace_id, 'membership.manage');
    }

    public function revoke(User $actor, Membership $membership): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $membership->workspace_id, 'membership.manage');
    }

    /**
     * Creating a membership requires workspace-scoped membership management.
     */
    public function create(User $actor, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'membership.manage');
    }
}
