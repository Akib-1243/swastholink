<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Policies;

use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Inventory\Enums\StockMovementType;

final class StockMovementPolicy
{
    public function __construct(private ProviderAccess $providers, private CapabilityResolver $capabilities) {}

    /** Receiving is daily work. Changing the amount without an event needs the manager. */
    public function record(User $actor, string $workspaceId, StockMovementType $type): bool
    {
        return $type === StockMovementType::Receipt ? $this->count($actor, $workspaceId) : $this->manage($actor, $workspaceId);
    }

    /** A verified professional of the workspace. */
    public function count(User $actor, string $workspaceId): bool
    {
        return in_array($workspaceId, $this->providers->workspaceIds($actor), true);
    }

    public function manage(User $actor, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }
}
