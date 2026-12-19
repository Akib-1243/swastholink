<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Returns\Policies;

use App\Modules\SupplyChain\Returns\Models\StockReturn;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a stock return.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `warehouse_id warehouses`.
 *
 * @extends RecordPolicy<StockReturn>
 */
final class StockReturnPolicy extends RecordPolicy
{

    protected const array PATH = [['warehouse_id', 'warehouses']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['warehouse_id' => 'warehouses', 'supplier_id' => 'suppliers', 'dispense_id' => 'medication_dispenses'];
}
