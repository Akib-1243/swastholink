<?php

declare(strict_types=1);

namespace App\Modules\Platform\AccessManagement\Queries;

use App\Modules\Platform\AccessManagement\Models\AccessReview;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Reviews of the workspaces whose members the user manages. */
final class AccessReviewQuery
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /**
     * @param  array{workspaceId?: string|null, membershipId?: string|null, decision?: string|null}  $filters
     * @return LengthAwarePaginator<int, AccessReview>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['membershipId'] ?? null, fn ($q, $id) => $q->where('membership_id', $id))
            ->when($filters['decision'] ?? null, fn ($q, $decision) => $q->where('decision', $decision))
            ->orderByDesc('reviewed_at')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<AccessReview>
     */
    public function visibleTo(User $user): Builder
    {
        return AccessReview::query()->with(['membership.user', 'reviewer'])
            ->whereIn('workspace_id', $this->capabilities->workspaceIdsWith($user, 'membership.manage'));
    }
}
