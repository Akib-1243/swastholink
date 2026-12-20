<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Who may submit, read and cancel one bounded intelligence request. */
final class IntelligenceRequestPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function submit(User $actor): bool
    {
        return $actor->hasVerifiedEmail();
    }

    public function view(User $actor, string $requesterId): bool
    {
        return $requesterId === $actor->id || $this->capabilities->hasPlatformCapability($actor, 'ai.manage');
    }

    public function cancel(User $actor, string $requesterId): bool
    {
        return $this->view($actor, $requesterId);
    }
}
