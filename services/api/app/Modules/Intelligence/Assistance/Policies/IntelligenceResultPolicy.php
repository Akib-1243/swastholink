<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Who may read and review an AI output. */
final class IntelligenceResultPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function view(User $actor, string $requesterId): bool
    {
        return $requesterId === $actor->id || $this->capabilities->hasPlatformCapability($actor, 'ai.manage');
    }

    public function review(User $actor, string $requesterId): bool
    {
        return $requesterId === $actor->id && $actor->hasVerifiedEmail();
    }
}
