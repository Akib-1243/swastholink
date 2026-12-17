<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedTasks\Queries;

use App\Modules\Intelligence\AssistedTasks\Models\AiTask;
use App\Modules\Intelligence\AssistedTasks\Policies\AiTaskPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * The tasks the actor may read.
 *
 * A person reads the tasks assigned to them. A manager of the workspace the
 * task belongs to reads every task of that workspace, because a manager may
 * reject a task that will not be done.
 */
final class AiTaskQuery
{
    public function __construct(private AiTaskPolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, AiTask>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['aiRequestId'] ?? null, fn ($q, $id) => $q->where('ai_request_id', $id))
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<AiTask>
     */
    public function visibleTo(User $user): Builder
    {
        $assigneeIds = $this->policy->readableAssigneeIds($user);
        $workspaceIds = $this->policy->manageableWorkspaceIds($user);
        $managesPlatform = $this->policy->managesPlatformTasks($user);

        return AiTask::query()->where(function (Builder $query) use ($assigneeIds, $workspaceIds, $managesPlatform): void {
            $query->whereIn('assigned_to', $assigneeIds);

            if ($workspaceIds !== []) {
                $query->orWhereIn('workspace_id', $workspaceIds);
            }

            if ($managesPlatform) {
                $query->orWhereNull('workspace_id');
            }
        });
    }
}
