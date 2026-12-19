<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Receiving\Policies;

use App\Modules\SupplyChain\Receiving\Models\Receipt;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a receipt.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `purchase_order_id purchase_orders`.
 *
 * @extends RecordPolicy<Receipt>
 */
final class ReceiptPolicy extends RecordPolicy
{

    protected const array PATH = [['purchase_order_id', 'purchase_orders']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['purchase_order_id' => 'purchase_orders', 'warehouse_id' => 'warehouses'];
}
