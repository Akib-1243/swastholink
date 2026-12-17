<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\ProductCatalog\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

final class ProductPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The manager of the workspace, or the maintainers of the shared list when there is no workspace. */
    public function manage(User $actor, ?string $workspaceId): bool
    {
        return $workspaceId === null
            ? $this->capabilities->hasPlatformCapability($actor, 'catalog.manage')
            : $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }
}
