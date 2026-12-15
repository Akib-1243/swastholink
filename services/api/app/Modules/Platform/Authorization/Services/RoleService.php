<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Services\InvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class RoleService
{
    public function __construct(private CapabilityResolver $permissions, private ContinuityGuard $guard, private AuditService $audit) {}

    public function delegate(User $actor, string $code, ?string $workspace): Role
    {
        $role = Role::query()->where('code', $code)->where('scope', $workspace ? 'workspace' : 'platform')->firstOrFail();
        if ($workspace === null) {
            abort_unless(in_array($code, ['platform_admin', 'platform_reviewer', 'audit_reader'], true)
                && $this->permissions->hasPlatformCapability($actor, 'role.manage'), 403);
        } else {
            abort_unless(in_array($code, ['workspace_owner', 'workspace_member', 'clinician'], true)
                && $this->permissions->hasWorkspaceCapability($actor, $workspace, 'membership.manage'), 403);
        }
        $granted = $this->permissions->forUser($actor);
        $available = array_column(array_filter($granted, fn (array $item): bool => ($item['workspaceId'] ?? null) === $workspace), 'code');
        // provider.enter is evaluated independently against each recipient's current credential.
        $delegable = $role->capabilities()->pluck('code')->reject(fn (string $cap): bool => $workspace !== null && $cap === 'provider.enter');
        abort_if($delegable->diff($available)->isNotEmpty(), 403);

        return $role;
    }

    /**
     * Grant the first platform administrator, which no existing actor can delegate.
     *
     * Console only: never expose this over HTTP. The audit row has no actor.
     */
    public function bootstrapAdministrator(string $email): User
    {
        return DB::transaction(function () use ($email): User {
            AuthorityLock::acquire(true);
            $role = Role::query()->where('code', 'platform_admin')->where('scope', 'platform')->firstOrFail();
            abort_if($role->users()->exists(), 409, 'A platform administrator already exists. Use the admin console to grant roles.');
            $target = User::query()->whereRaw('LOWER(email) = ?', [Str::lower(trim($email))])->lockForUpdate()->first();
            abort_if($target === null, 404, 'No account uses that email address. Register it first.');
            abort_if($target->status !== 'active' || ! $target->hasVerifiedEmail(), 409, 'The account must be active with a verified email address.');
            $target->roles()->attach($role->id);
            $this->audit->record(Request::create('/'), 'role.grant', 'user', (string) $target->id, reasonCode: 'administrative', roleCode: 'platform_admin');

            return $target;
        });
    }

    public function change(Request $request, int $userId, string $code, ?string $workspace, bool $grant): void
    {
        AuthorityLock::acquire(true);
        $actor = $request->user();
        abort_if($actor->id === $userId, 403);
        $role = $this->delegate($actor, $code, $workspace);
        $target = User::query()->lockForUpdate()->findOrFail($userId);
        abort_if($grant && ($target->status !== 'active' || ! $target->hasVerifiedEmail()), 409);
        $member = $workspace === null ? null : Membership::query()->where('workspace_id', $workspace)
            ->where('status', 'active')->where('user_id', $userId)->lockForUpdate()->firstOrFail();
        $roles = ($member ?? $target)->roles();
        abort_if($roles->where('roles.id', $role->id)->exists() === $grant, 409);
        if ($grant) {
            $roles->attach($role->id);
            $this->audit->record($request, 'role.grant', 'user', (string) $userId, workspaceId: $workspace, roleCode: $code);
        } else {
            if ($code === 'platform_admin') {
                $this->guard->administrator($target);
            }
            if ($member && $code === 'workspace_owner') {
                $this->guard->owner($member);
            }
            $roles->detach($role->id);
            if ($workspace !== null && $code === 'workspace_owner') {
                InvitationService::cancel($workspace, $userId);
            }
            $this->audit->record($request, 'role.revoke', 'user', (string) $userId, workspaceId: $workspace, roleCode: $code);
        }
    }
}
