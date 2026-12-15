<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Actions;

use App\Modules\Platform\Authorization\Events\PermissionGranted;
use App\Modules\Platform\Authorization\Models\Capability;
use App\Modules\Platform\Authorization\Models\Role;

/**
 * Add a permission to a role. PermissionService checks it and holds the transaction;
 * the audit listener records the event.
 */
final class GrantPermission
{
    public function handle(Role $role, Capability $capability): void
    {
        $role->capabilities()->attach($capability->id);
        PermissionGranted::dispatch($role, $capability);
    }
}
