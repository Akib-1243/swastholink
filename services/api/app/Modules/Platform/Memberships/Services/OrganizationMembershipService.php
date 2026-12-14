<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Services;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Authorization\Services\ContinuityGuard;
use App\Modules\Platform\Authorization\Services\RoleService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

final class OrganizationMembershipService
{
    public function __construct(private RoleService $roles, private ContinuityGuard $guard) {}

    public function bootstrap(Workspace $workspace, User $actor): Membership
    {
        $role = Role::query()->where('scope', 'workspace')->where('code', 'workspace_owner')
            ->whereHas('capabilities', fn ($q) => $q->where('code', 'membership.manage'))->firstOrFail();
        $member = $workspace->memberships()->create(['user_id' => $actor->id, 'status' => 'active', 'joined_at' => now()]);
        $member->roles()->attach($role->id);

        return $member;
    }

    public function isActiveMember(User $user, string $workspaceId): bool
    {
        return Membership::query()
            ->where('user_id', $user->id)
            ->where('workspace_id', $workspaceId)
            ->eligible()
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
            ->eligible()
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
            ->eligible()
            ->whereHas('workspace', fn ($q) => $q->where('organization_id', $organizationId))
            ->whereHas('roles', fn ($q) => $q->where('scope', 'workspace')->whereHas('capabilities', fn ($c) => $c->where('code', 'organization.manage')))
            ->exists();
    }

    /**
     * @return LengthAwarePaginator<int, Membership>
     */
    public function paginateForUser(User $user, int $page = 1, int $perPage = 20, ?string $workspaceId = null): LengthAwarePaginator
    {
        if ($workspaceId !== null) {
            abort_unless($user->can('create', [Membership::class, $workspaceId]), 403);
        }

        return Membership::query()
            ->when($workspaceId, fn ($q) => $q->where('workspace_id', $workspaceId), fn ($q) => $q->where('user_id', $user->id)
                ->whereHas('workspace', fn ($ws) => $ws->where('status', 'active')->where(fn ($q) => $q->whereNull('organization_id')->orWhereHas('organization', fn ($org) => $org->where('status', 'active')))))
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
            $workspace = Workspace::query()->whereNotNull('organization_id')->lockForUpdate()->findOrFail($workspaceId);
            abort_if($actor->id === $userId, 403);
            $role = $this->roles->delegate($actor, $roleCode, $workspaceId);
            User::query()->where('status', 'active')->whereNotNull('email_verified_at')->lockForUpdate()->findOrFail($userId);
            $membership = Membership::query()->firstOrNew(['workspace_id' => $workspace->id, 'user_id' => $userId]);
            abort_if($membership->exists && $membership->status !== 'revoked', 409);
            $membership->status = 'active';
            $membership->joined_at = now();
            $membership->save();
            $membership->roles()->sync([$role->id]);

            return $membership->load('roles', 'workspace');
        });
    }

    public function transition(User $actor, Membership $member, string $action): Membership
    {
        if ($action === 'leave') {
            abort_unless($actor->id === $member->user_id && $this->isActiveMember($actor, $member->workspace_id), 403);
        } else {
            abort_unless($actor->can('revoke', $member), 403);
        }
        $expected = match ($action) {
            'reactivate' => ['suspended'],
            'revoke' => ['active', 'suspended'],
            default => ['active'],
        };
        abort_unless(in_array($member->status, $expected, true), 409);
        if ($action === 'reactivate') {
            abort_unless($member->user?->status === 'active' && $member->user->hasVerifiedEmail(), 409);
            $member->status = 'active';
        } else {
            $this->guard->owner($member);
            $member->roles()->detach();
            $member->status = $action === 'suspend' ? 'suspended' : 'revoked';
            InvitationService::cancel($member->workspace_id, $member->user_id);
            InvitationService::cancelRecipient($member->workspace_id, $member->user->email);
        }
        $member->save();

        return $member->load('roles', 'workspace');
    }
}
