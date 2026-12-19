<?php

declare(strict_types=1);

namespace App\Modules\Finance\Claims\Policies;

use App\Modules\Finance\Claims\Models\Claim;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a claim.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `invoice_id invoices` → `billing_account_id billing_accounts`.
 *
 * @extends RecordPolicy<Claim>
 */
final class ClaimPolicy extends RecordPolicy
{

    protected const array PATH = [['invoice_id', 'invoices'], ['billing_account_id', 'billing_accounts']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
