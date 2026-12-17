<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedWorkflows\Policies;

use App\Modules\Intelligence\AssistedWorkflows\Models\AiWorkflowDefinition;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change an assisted workflow.
 *
 * A workflow belongs to a workspace, or to the platform when it belongs to no
 * workspace. The managers of that workspace decide what the assistant may do.
 */
final class AiWorkflowPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor may write a workflow for this workspace. */
    public function write(User $actor, ?string $workspaceId): bool
    {
        if ($workspaceId === null) {
            return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /** The actor may approve this workflow. */
    public function approve(User $actor, AiWorkflowDefinition $workflow): bool
    {
        return $this->write($actor, $workflow->workspace_id);
    }

    /** The actor may retire this workflow. */
    public function retire(User $actor, AiWorkflowDefinition $workflow): bool
    {
        return $this->approve($actor, $workflow);
    }

    /**
     * The workspaces whose workflows the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->capabilities->workspaceIdsWith($actor, 'workspace.manage');
    }

    /** The actor may read the workflows that belong to no workspace. */
    public function readsPlatformWorkflows(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }
}
