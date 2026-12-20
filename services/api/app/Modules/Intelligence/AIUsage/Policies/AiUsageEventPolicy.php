<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIUsage\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Who may read AI usage events: the requester, or AI governance. */
final class AiUsageEventPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function readsAll(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'ai.manage');
    }

    public function view(User $actor, string $requesterId): bool
    {
        return $requesterId === $actor->id || $this->readsAll($actor);
    }
}
