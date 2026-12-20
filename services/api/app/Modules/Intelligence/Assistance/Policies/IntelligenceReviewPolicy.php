<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Who may read and record a review decision about an AI output. */
final class IntelligenceReviewPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function view(User $actor, string $reviewerId): bool
    {
        return $reviewerId === $actor->id || $this->capabilities->hasPlatformCapability($actor, 'ai.manage');
    }

    public function record(User $actor): bool
    {
        return $actor->hasVerifiedEmail();
    }
}
