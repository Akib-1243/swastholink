<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Policies;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

final class RolePolicy
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
    ) {}

    public function view(User $actor, Role $role): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'admin.enter');
    }

    public function create(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'admin.enter');
    }

    public function update(User $actor, Role $role): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'admin.enter');
    }

    /**
     * A role that is assigned to any user must not be deleted outright;
     * it is revoked instead so that historic audit rows stay interpretable.
     */
    public function delete(User $actor, Role $role): bool
    {
        if (! $this->capabilities->hasPlatformCapability($actor, 'admin.enter')) {
            return false;
        }

        return ! $role->users()->exists();
    }
}
