<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\StockTransfers\Policies;

use App\Modules\SupplyChain\StockTransfers\Models\StockTransfer;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a stock transfer.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `from_warehouse_id warehouses`.
 *
 * @extends RecordPolicy<StockTransfer>
 */
final class StockTransferPolicy extends RecordPolicy
{

    protected const array PATH = [['from_warehouse_id', 'warehouses']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['from_warehouse_id' => 'warehouses', 'to_warehouse_id' => 'warehouses'];
}
