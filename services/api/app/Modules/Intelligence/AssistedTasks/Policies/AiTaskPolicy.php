<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedTasks\Policies;

use App\Modules\Intelligence\AssistedTasks\Models\AiTask;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change an assisted task.
 *
 * The person the task is assigned to accepts it and finishes it. A manager of
 * the workspace the task belongs to may reject a task that will not be done.
 */
final class AiTaskPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor may accept the task. */
    public function accept(User $actor, AiTask $task): bool
    {
        return (int) $task->assigned_to === (int) $actor->id;
    }

    /** The actor may finish the task. */
    public function complete(User $actor, AiTask $task): bool
    {
        return (int) $task->assigned_to === (int) $actor->id;
    }

    /** The actor may reject the task. */
    public function reject(User $actor, AiTask $task): bool
    {
        if ($task->workspace_id === null) {
            return $this->capabilities->hasPlatformCapability($actor, 'ai.manage');
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $task->workspace_id, 'workspace.manage')
            || $this->capabilities->hasPlatformCapability($actor, 'ai.manage');
    }

    /**
     * The tasks the actor may read: the ones assigned to them.
     *
     * @return list<int>
     */
    public function readableAssigneeIds(User $actor): array
    {
        return [(int) $actor->id];
    }

    /**
     * The workspaces whose tasks the actor may manage.
     *
     * @return list<string>
     */
    public function manageableWorkspaceIds(User $actor): array
    {
        return $this->capabilities->workspaceIdsWith($actor, 'workspace.manage');
    }

    /** The actor may manage the tasks that belong to no workspace. */
    public function managesPlatformTasks(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'ai.manage');
    }
}
