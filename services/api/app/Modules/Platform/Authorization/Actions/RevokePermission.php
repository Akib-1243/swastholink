<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Actions;

use App\Modules\Platform\Authorization\Events\PermissionRevoked;
use App\Modules\Platform\Authorization\Models\Capability;
use App\Modules\Platform\Authorization\Models\Role;

/**
 * Take a permission away from a role. PermissionService checks it and holds the transaction;
 * the audit listener records the event.
 */
final class RevokePermission
{
    public function handle(Role $role, Capability $capability): void
    {
        $role->capabilities()->detach($capability->id);
        PermissionRevoked::dispatch($role, $capability);
    }
}
