<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Reconciliation\Policies;

use App\Modules\Interoperability\Reconciliation\Models\ExchangeReconciliation;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a exchange reconciliation.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `exchange_id exchange_transactions` → `connection_id system_connections`.
 *
 * @extends RecordPolicy<ExchangeReconciliation>
 */
final class ExchangeReconciliationPolicy extends RecordPolicy
{

    protected const array PATH = [['exchange_id', 'exchange_transactions'], ['connection_id', 'system_connections']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
