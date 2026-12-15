<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Events\RoleAssigned;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use Illuminate\Http\Request;

/**
 * Give a role, either platform-wide or inside one workspace.
 *
 * RoleService checks the actor first and holds the lock.
 */
final class AssignRole
{
    public function __construct(private AuditService $audit) {}

    public function handle(Request $request, User $target, Role $role, ?Membership $member): void
    {
        ($member ?? $target)->roles()->attach($role->id);
        $this->audit->record($request, 'role.grant', 'user', (string) $target->id, workspaceId: $member?->workspace_id, roleCode: $role->code);
        RoleAssigned::dispatch($target, $role, $member?->workspace_id);
    }
}
