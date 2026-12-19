<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Policies;

use App\Modules\SupplyChain\PurchaseOrders\Models\PurchaseOrder;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a purchase orders.
 *
 * These are workspace records, so the managers of that workspace move them
 * through their steps. No new capability codes are introduced: the existing
 * workspace.manage capability is what gates a state change.
 */
final class PurchaseOrderPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor may move this record to its next step. */
    public function manage(User $actor, PurchaseOrder $record): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $record->workspace_id, 'workspace.manage');
    }

    /**
     * The workspaces whose records the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->capabilities->workspaceIdsWith($actor, 'workspace.manage');
    }

    /**
     * The design says approved_by must differ from ordered_by.
     */
    public function separatesDuties(PurchaseOrder $record, string $actorId): bool
    {
        return $record->ordered_by !== $actorId;
    }
}
