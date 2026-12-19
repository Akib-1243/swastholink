<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Procurement\Policies;

use App\Modules\SupplyChain\Procurement\Models\ProcurementCase;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a procurement cases.
 *
 * These are workspace records, so the managers of that workspace move them
 * through their steps. No new capability codes are introduced: the existing
 * workspace.manage capability is what gates a state change.
 */
final class ProcurementCasePolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor may move this record to its next step. */
    public function manage(User $actor, ProcurementCase $record): bool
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
}
