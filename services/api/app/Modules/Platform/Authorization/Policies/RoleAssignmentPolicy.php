<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

final class RoleAssignmentPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** Seeing who holds which role needs the same permission as changing it. */
    public function viewAny(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'role.manage');
    }
}
