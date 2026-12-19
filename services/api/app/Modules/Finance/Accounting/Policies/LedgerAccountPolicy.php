<?php

declare(strict_types=1);

namespace App\Modules\Finance\Accounting\Policies;

use App\Modules\Finance\Accounting\Models\LedgerAccount;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a ledger account.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<LedgerAccount>
 */
final class LedgerAccountPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['parent_id' => 'ledger_accounts'];
}
