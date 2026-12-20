<?php

declare(strict_types=1);

namespace App\Modules\Governance\Complaints\Queries;

use App\Modules\Governance\Complaints\Models\Complaint;
use App\Modules\Governance\Complaints\Policies\ComplaintPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The complaints the actor may read. */
final class ComplaintQuery
{
    public function __construct(private ComplaintPolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, Complaint>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<Complaint>
     */
    public function visibleTo(User $user): Builder
    {
        $workspaceIds = $this->policy->readableWorkspaceIds($user);
        $readsPlatform = $this->policy->readsPlatformComplaints($user);

        // An account with no readable workspace reads no records: an empty where closure would match every row.
        if ($workspaceIds === [] && ! $readsPlatform) {
            return Complaint::query()->whereRaw('1 = 0');
        }

        return Complaint::query()->where(function (Builder $query) use ($workspaceIds, $readsPlatform): void {
            if ($workspaceIds !== []) {
                $query->whereIn('workspace_id', $workspaceIds);
            }

            if ($readsPlatform) {
                $query->orWhereNull('workspace_id');
            }
        });
    }
}
