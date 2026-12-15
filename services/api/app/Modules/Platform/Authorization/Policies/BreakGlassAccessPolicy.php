<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Policies;

use App\Modules\Platform\Authorization\Models\BreakGlassAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

final class BreakGlassAccessPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** Only verified clinicians working in the workspace. Administrators get no shortcut. */
    public function request(User $actor, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'provider.enter');
    }

    /** Workspace managers review every use. */
    public function review(User $actor, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'membership.manage');
    }

    public function terminate(User $actor, BreakGlassAccess $access): bool
    {
        return $actor->id === $access->user_id || $this->review($actor, $access->workspace_id);
    }
}
