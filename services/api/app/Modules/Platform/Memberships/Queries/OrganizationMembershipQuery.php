<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * Membership lists. The caller checks access to the workspace first.
 */
final class OrganizationMembershipQuery
{
    /**
     * A person's own memberships in working organizations.
     *
     * @return LengthAwarePaginator<int, Membership>
     */
    public function forUser(User $user, int $page, int $perPage): LengthAwarePaginator
    {
        return $this->paginate(Membership::query()->where('user_id', $user->id)
            ->whereHas('workspace', fn ($ws) => $ws->where('status', 'active')
                ->where(fn ($q) => $q->whereNull('organization_id')
                    ->orWhereHas('organization', fn ($org) => $org->where('status', 'active')))), $page, $perPage);
    }

    /**
     * Everyone in a workspace, whatever their status.
     *
     * @return LengthAwarePaginator<int, Membership>
     */
    public function forWorkspace(string $workspaceId, int $page, int $perPage): LengthAwarePaginator
    {
        return $this->paginate(Membership::query()->where('workspace_id', $workspaceId), $page, $perPage);
    }

    /**
     * @param  Builder<Membership>  $query
     * @return LengthAwarePaginator<int, Membership>
     */
    private function paginate(Builder $query, int $page, int $perPage): LengthAwarePaginator
    {
        return $query->with(['roles', 'workspace'])->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage, ['*'], 'page', $page);
    }
}
