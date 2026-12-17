<?php

declare(strict_types=1);

namespace App\Modules\Governance\Disputes\Queries;

use App\Modules\Governance\Disputes\Models\Dispute;
use App\Modules\Governance\Disputes\Policies\DisputePolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The disputes the actor may read. */
final class DisputeQuery
{
    public function __construct(private DisputePolicy $policy) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, Dispute>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<Dispute>
     */
    public function visibleTo(User $user): Builder
    {
        return Dispute::query()->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user));
    }
}
