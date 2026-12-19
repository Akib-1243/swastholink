<?php

declare(strict_types=1);

namespace App\Modules\Finance\Commissions\Policies;

use App\Modules\Finance\Commissions\Models\Commission;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a commission.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `payment_id payments` → `invoice_id invoices` → `billing_account_id billing_accounts`.
 *
 * @extends RecordPolicy<Commission>
 */
final class CommissionPolicy extends RecordPolicy
{

    protected const array PATH = [['payment_id', 'payments'], ['invoice_id', 'invoices'], ['billing_account_id', 'billing_accounts']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
