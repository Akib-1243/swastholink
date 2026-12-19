<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payables\Policies;

use App\Modules\Finance\Payables\Models\Payable;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a payable.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<Payable>
 */
final class PayablePolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['purchase_order_id' => 'purchase_orders'];
}
