<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\TestCatalog\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** People who manage a workspace manage the tests it offers. */
final class TestOfferingPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function manage(User $actor, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }
}
