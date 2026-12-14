<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

final class AccountPolicy
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
    ) {}

    /**
     * A user may always read and update their own account.
     */
    public function view(User $actor, User $subject): bool
    {
        return $actor->id === $subject->id;
    }

    public function update(User $actor, User $subject): bool
    {
        return $actor->id === $subject->id;
    }

    /**
     * Administrative account lifecycle changes require a platform capability.
     */
    public function suspend(User $actor, User $subject): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'admin.enter');
    }

    public function reactivate(User $actor, User $subject): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'admin.enter');
    }

    public function close(User $actor, User $subject): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'admin.enter');
    }
}
