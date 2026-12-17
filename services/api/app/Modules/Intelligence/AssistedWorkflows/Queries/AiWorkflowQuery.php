<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedWorkflows\Queries;

use App\Modules\Intelligence\AssistedWorkflows\Models\AiWorkflowDefinition;
use App\Modules\Intelligence\AssistedWorkflows\Policies\AiWorkflowPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * The workflows the actor may read.
 *
 * A workspace workflow is read by that workspace's managers. A platform
 * workflow, which belongs to no workspace, is read by the platform
 * administrators.
 */
final class AiWorkflowQuery
{
    public function __construct(private AiWorkflowPolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, AiWorkflowDefinition>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['workflowKey'] ?? null, fn ($q, $key) => $q->where('workflow_key', $key))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<AiWorkflowDefinition>
     */
    public function visibleTo(User $user): Builder
    {
        $workspaceIds = $this->policy->readableWorkspaceIds($user);
        $readsPlatform = $this->policy->readsPlatformWorkflows($user);

        return AiWorkflowDefinition::query()->where(function (Builder $query) use ($workspaceIds, $readsPlatform): void {
            if ($workspaceIds !== []) {
                $query->whereIn('workspace_id', $workspaceIds);
            }

            if ($readsPlatform) {
                $query->orWhereNull('workspace_id');
            }
        });
    }
}
