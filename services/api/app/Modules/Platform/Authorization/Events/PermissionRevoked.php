<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Events;

use App\Modules\Platform\Authorization\Models\Capability;
use App\Modules\Platform\Authorization\Models\Role;
use Illuminate\Foundation\Events\Dispatchable;

final readonly class PermissionRevoked
{
    use Dispatchable;

    public function __construct(public Role $role, public Capability $capability) {}
}
