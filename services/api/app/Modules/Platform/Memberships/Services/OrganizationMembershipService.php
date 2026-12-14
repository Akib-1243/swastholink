<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Services;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

final class OrganizationMembershipService
{
    public function isActiveMember(User $user, string $workspaceId): bool
    {
        return Membership::query()
            ->where('user_id', $user->id)
            ->where('workspace_id', $workspaceId)
            ->where('status', 'active')
            ->exists();
    }

    public function ownsOrganization(User $user, string $organizationId): bool
    {
        return Membership::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas('workspace', fn ($q) => $q->where('organization_id', $organizationId))
            ->whereHas('roles', fn ($q) => $q->where('code', 'workspace_owner'))
            ->exists();
    }

    /**
     * @return LengthAwarePaginator<int, Membership>
     */
    public function paginateForUser(User $user, int $page = 1, int $perPage = 20): LengthAwarePaginator
    {
        return Membership::query()
            ->where('user_id', $user->id)
            ->with(['roles', 'workspace'])
            ->orderByDesc('created_at')
            ->orderBy('id')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function findWithRoles(string $id): ?Membership
    {
        return Membership::query()->with('roles')->find($id);
    }

    public function revokeWithLastOwnerGuard(Membership $membership): Membership
    {
        return DB::transaction(function () use ($membership): Membership {
            /** @var Membership $locked */
            $locked = Membership::query()->with('roles')->lockForUpdate()->findOrFail($membership->id);

            $isOwner = $locked->roles->contains('code', 'workspace_owner');
            if ($isOwner) {
                $activeOwnerCount = Membership::query()
                    ->where('workspace_id', $locked->workspace_id)
                    ->where('status', 'active')
                    ->whereHas('roles', fn ($q) => $q->where('code', 'workspace_owner'))
                    ->lockForUpdate()
                    ->count();

                if ($activeOwnerCount <= 1) {
                    abort(409, 'Cannot revoke the last active workspace owner.');
                }
            }

            $locked->update(['status' => 'revoked']);

            return $locked->refresh()->load('roles', 'workspace');
        });
    }
}
