<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Queries;

use App\Modules\Platform\Memberships\Models\Membership;
use Illuminate\Database\Eloquent\Builder;

/**
 * Reusable read queries over workspace memberships.
 */
final class OrganizationMembershipQuery
{
    /**
     * @param  Builder<Membership>  $query
     * @return Builder<Membership>
     */
    public function active(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * @param  Builder<Membership>  $query
     * @return Builder<Membership>
     */
    public function forWorkspace(Builder $query, string $workspaceId): Builder
    {
        return $query->where('workspace_id', $workspaceId);
    }

    /**
     * @param  Builder<Membership>  $query
     * @return Builder<Membership>
     */
    public function forUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * @param  Builder<Membership>  $query
     * @return Builder<Membership>
     */
    public function withRole(Builder $query, string $roleCode): Builder
    {
        return $query->whereHas('roles', fn (Builder $roles) => $roles->where('code', $roleCode));
    }
}
