<?php

declare(strict_types=1);

namespace App\Modules\Analytics\BusinessAnalytics\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Managers of a workspace read its business analytics. */
final class BusinessAnalyticsPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /**
     * @return list<string>
     */
    public function workspaceIds(User $actor): array
    {
        return array_values($this->capabilities->workspaceIdsWith($actor, 'workspace.manage'));
    }
}
