<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Who may read and record feedback about an AI output. */
final class IntelligenceFeedbackPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function record(User $actor): bool
    {
        return $actor->hasVerifiedEmail();
    }

    public function view(User $actor, string $userId): bool
    {
        return $userId === $actor->id || $this->capabilities->hasPlatformCapability($actor, 'ai.manage');
    }
}
