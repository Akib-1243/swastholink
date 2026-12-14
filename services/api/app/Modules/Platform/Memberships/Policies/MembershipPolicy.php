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

    public function revoke(User $actor, Membership $membership): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $membership->workspace_id, 'membership.manage');
    }
}
