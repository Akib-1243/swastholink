<?php

declare(strict_types=1);

namespace App\Modules\Analytics\OperationalAnalytics\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Managers of a workspace read its operational analytics. */
final class OperationalAnalyticsPolicy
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
