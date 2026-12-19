<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Policies;

use App\Modules\Finance\FinancialReconciliation\Models\FinancialReconciliation;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a financial reconciliations.
 *
 * These are workspace records, so the managers of that workspace move them
 * through their steps. No new capability codes are introduced: the existing
 * workspace.manage capability is what gates a state change.
 */
final class FinancialReconciliationPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor may move this record to its next step. */
    public function manage(User $actor, FinancialReconciliation $record): bool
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
     * The design says reviewed_by must differ from prepared_by.
     */
    public function separatesDuties(FinancialReconciliation $record, string $actorId): bool
    {
        return $record->prepared_by !== $actorId;
    }
}
