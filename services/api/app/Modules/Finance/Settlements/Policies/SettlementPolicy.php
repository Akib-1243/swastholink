<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Policies;

use App\Modules\Finance\Settlements\Models\Settlement;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a settlements.
 *
 * These are workspace records, so the managers of that workspace move them
 * through their steps. No new capability codes are introduced: the existing
 * workspace.manage capability is what gates a state change.
 */
final class SettlementPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor may move this record to its next step. */
    public function manage(User $actor, Settlement $record): bool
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
