<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Services;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Workspaces\Models\Workspace;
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

    /**
     * Whether the user has any active membership in a workspace of the
     * organisation.
     */
    public function memberOfOrganization(User $user, string $organizationId): bool
    {
        return Membership::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas('workspace', fn ($q) => $q->where('organization_id', $organizationId))
            ->exists();
    }

    /**
     * Whether the user owns the organisation — holds the workspace owner role
     * in one of its workspaces.
     */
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

    /**
     * Create a membership and attach the requested role.
     *
     * The role is attached at membership scope, not platform scope — a role
     * granted inside one workspace must not confer that role in every other
     * workspace the user belongs to.
     */
    public function create(User $actor, string $workspaceId, int $userId, string $roleCode): Membership
    {
        return DB::transaction(function () use ($actor, $workspaceId, $userId, $roleCode): Membership {
            Workspace::query()->lockForUpdate()->findOrFail($workspaceId);
            abort_unless($actor->can('create', [Membership::class, $workspaceId]), 403);
            $role = Role::query()->where('scope', 'workspace')->where('code', $roleCode)->firstOrFail();
            $membership = Membership::query()->firstOrNew([
                'workspace_id' => $workspaceId,
                'user_id' => $userId,
            ]);

            if ($membership->exists && $membership->status !== 'active') {
                $membership->roles()->detach();
            }
            $membership->status = 'active';
            $membership->joined_at ??= now();
            $membership->save();

            DB::table('membership_roles')->insertOrIgnore([
                'membership_id' => $membership->id,
                'role_id' => $role->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $membership->refresh()->load('roles', 'workspace');
        });
    }

    public function revokeWithLastOwnerGuard(User $actor, Membership $membership): Membership
    {
        return DB::transaction(function () use ($actor, $membership): Membership {
            // Serialize grants and revocations before checking authority or counting owners.
            Workspace::query()->lockForUpdate()->findOrFail($membership->workspace_id);
            /** @var Membership $locked */
            $locked = Membership::query()->with('roles')->lockForUpdate()->findOrFail($membership->id);
            abort_unless($actor->can('revoke', $locked), 403);

            $isOwner = $locked->roles->contains('code', 'workspace_owner');
            if ($isOwner) {
                $activeOwnerCount = Membership::query()
                    ->where('workspace_id', $locked->workspace_id)
                    ->where('status', 'active')
                    ->whereHas('roles', fn ($q) => $q->where('code', 'workspace_owner'))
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
