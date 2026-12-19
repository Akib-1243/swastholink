<?php

declare(strict_types=1);

namespace App\Modules\Finance\Reimbursements\Policies;

use App\Modules\Finance\Reimbursements\Models\Reimbursement;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a reimbursement.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `claim_id claims` → `invoice_id invoices` → `billing_account_id billing_accounts`.
 *
 * @extends RecordPolicy<Reimbursement>
 */
final class ReimbursementPolicy extends RecordPolicy
{

    protected const array PATH = [['claim_id', 'claims'], ['invoice_id', 'invoices'], ['billing_account_id', 'billing_accounts']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
