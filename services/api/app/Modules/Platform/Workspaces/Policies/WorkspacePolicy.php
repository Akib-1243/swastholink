<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;

final class WorkspacePolicy
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
    ) {}

    /**
     * Read access is limited to active members of the workspace.
     */
    public function view(User $actor, Workspace $workspace): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspace->id, 'workspace.read');
    }

    public function update(User $actor, Workspace $workspace): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspace->id, 'workspace.manage');
    }
}
