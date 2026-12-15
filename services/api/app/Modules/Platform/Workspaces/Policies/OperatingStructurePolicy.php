<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;

final class OperatingStructurePolicy
{
    public function __construct(private WorkspacePolicy $workspaces, private CapabilityResolver $capabilities) {}

    public function view(User $actor, Workspace $workspace): bool
    {
        return $this->workspaces->view($actor, $workspace);
    }

    /** Only organization managers see workspaces they are not a member of. */
    public function viewWholeOrganization(User $actor, Workspace $workspace): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspace->id, 'organization.manage');
    }
}
