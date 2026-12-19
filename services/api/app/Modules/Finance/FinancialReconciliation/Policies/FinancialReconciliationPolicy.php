<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Policies;

use App\Modules\Finance\FinancialReconciliation\Models\FinancialReconciliation;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a financial reconciliation.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<FinancialReconciliation>
 */
final class FinancialReconciliationPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['settlement_id' => 'settlements'];

    /**
     * The design says the person who closed a reconciliation may not be the one
     * who prepared it.
     */
    public function separatesDuties(FinancialReconciliation $record, string $actorId): bool
    {
        return $record->prepared_by !== $actorId;
    }
}
