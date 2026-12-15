<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Events\RoleRevoked;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Authorization\Services\ContextualAccessService;
use App\Modules\Platform\Authorization\Services\ContinuityGuard;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Services\InvitationService;
use Illuminate\Http\Request;

/**
 * Take a role away. The last administrator and the last workspace owner cannot lose theirs.
 *
 * RoleService checks the actor first and holds the lock.
 */
final class RevokeRole
{
    public function __construct(private ContinuityGuard $guard, private ContextualAccessService $contextual, private AuditService $audit) {}

    public function handle(Request $request, User $target, Role $role, ?Membership $member): void
    {
        if ($role->code === 'platform_admin') {
            $this->guard->administrator($target);
        }
        if ($member && $role->code === 'workspace_owner') {
            $this->guard->owner($member);
        }
        ($member ?? $target)->roles()->detach($role->id);
        if ($member && $role->code === 'workspace_owner') {
            InvitationService::cancel($member->workspace_id, $target->id);
            $this->contextual->withdraw($target->id, $member->workspace_id, $request->user()->id);
        }
        $this->audit->record($request, 'role.revoke', 'user', (string) $target->id, workspaceId: $member?->workspace_id, roleCode: $role->code);
        RoleRevoked::dispatch($target, $role, $member?->workspace_id);
    }
}
