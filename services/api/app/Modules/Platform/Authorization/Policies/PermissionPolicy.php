<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Policies;

use App\Modules\Platform\Authorization\Models\Capability;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

final class PermissionPolicy
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
    ) {}

    public function viewAny(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'admin.enter');
    }

    public function view(User $actor, Capability $capability): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'admin.enter');
    }

    public function create(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'admin.enter');
    }

    public function update(User $actor, Capability $capability): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'admin.enter');
    }

    /**
     * A capability still granted by a role must not be removed.
     */
    public function delete(User $actor, Capability $capability): bool
    {
        if (! $this->capabilities->hasPlatformCapability($actor, 'admin.enter')) {
            return false;
        }

        return ! $capability->roles()->exists();
    }
}
