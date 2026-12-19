<?php

declare(strict_types=1);

namespace App\Modules\Finance\Refunds\Policies;

use App\Modules\Finance\Refunds\Models\Refund;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a refund.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `payment_id payments` → `invoice_id invoices` → `billing_account_id billing_accounts`.
 *
 * @extends RecordPolicy<Refund>
 */
final class RefundPolicy extends RecordPolicy
{

    protected const array PATH = [['payment_id', 'payments'], ['invoice_id', 'invoices'], ['billing_account_id', 'billing_accounts']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
