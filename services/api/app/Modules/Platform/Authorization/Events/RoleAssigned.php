<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Events;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Events\Dispatchable;

final readonly class RoleAssigned
{
    use Dispatchable;

    /** The workspace is null for a platform role. */
    public function __construct(public User $user, public Role $role, public ?string $workspaceId) {}
}
