<?php

declare(strict_types=1);

namespace App\Modules\Governance\IncidentManagement\Queries;

use App\Modules\Governance\IncidentManagement\Models\Incident;
use App\Modules\Governance\IncidentManagement\Policies\IncidentPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The incidents the actor may read. */
final class IncidentQuery
{
    public function __construct(private IncidentPolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, Incident>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('occurred_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<Incident>
     */
    public function visibleTo(User $user): Builder
    {
        $workspaceIds = $this->policy->readableWorkspaceIds($user);
        $readsPlatform = $this->policy->readsPlatformIncidents($user);

        return Incident::query()->where(function (Builder $query) use ($workspaceIds, $readsPlatform): void {
            if ($workspaceIds !== []) {
                $query->whereIn('workspace_id', $workspaceIds);
            }

            if ($readsPlatform) {
                $query->orWhereNull('workspace_id');
            }
        });
    }
}
