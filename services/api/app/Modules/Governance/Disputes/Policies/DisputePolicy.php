<?php

declare(strict_types=1);

namespace App\Modules\Governance\Disputes\Policies;

use App\Modules\Governance\Disputes\Models\Dispute;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a dispute.
 *
 * A dispute belongs to a workspace. The managers of that workspace decide it.
 * The person who raised it may read it, so they can see the decision.
 */
final class DisputePolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor may raise a dispute in this workspace. */
    public function raise(User $actor, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.read')
            || $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /** The actor may review, resolve and reject this dispute. */
    public function manage(User $actor, Dispute $dispute): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $dispute->workspace_id, 'workspace.manage');
    }

    /**
     * The workspaces whose disputes the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->capabilities->workspaceIdsWith($actor, 'workspace.manage');
    }
}
