<?php

declare(strict_types=1);

namespace App\Modules\Governance\Policies\Queries;

use App\Modules\Governance\Policies\Models\GovernancePolicy;
use App\Modules\Governance\Policies\Policies\GovernancePolicyPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * The policies the actor may read.
 *
 * A workspace policy is read by that workspace's managers. A platform policy,
 * which belongs to no workspace, is read by the platform administrators.
 */
final class GovernancePolicyQuery
{
    public function __construct(private GovernancePolicyPolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, GovernancePolicy>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<GovernancePolicy>
     */
    public function visibleTo(User $user): Builder
    {
        $workspaceIds = $this->policy->readableWorkspaceIds($user);
        $readsPlatform = $this->policy->readsPlatformPolicies($user);

        // An account with no readable workspace reads no records: an empty where closure would match every row.
        if ($workspaceIds === [] && ! $readsPlatform) {
            return GovernancePolicy::query()->whereRaw('1 = 0');
        }

        return GovernancePolicy::query()->where(function (Builder $query) use ($workspaceIds, $readsPlatform): void {
            if ($workspaceIds !== []) {
                $query->whereIn('workspace_id', $workspaceIds);
            }

            if ($readsPlatform) {
                $query->orWhereNull('workspace_id');
            }
        });
    }
}
