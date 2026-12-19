<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Returns\Queries;

use App\Modules\SupplyChain\Returns\Models\StockReturn;
use App\Modules\SupplyChain\Returns\Policies\StockReturnPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The stock return records a user may see.
 *
 * @extends RecordQuery<StockReturn>
 */
final class StockReturnQuery extends RecordQuery
{
    protected const array FILTERS = [
        'warehouseId' => 'warehouse_id',
        'batchId' => 'batch_id',
        'supplierId' => 'supplier_id',
        'dispenseId' => 'dispense_id',
        'movementId' => 'movement_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(StockReturnPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return StockReturn::class;
    }
}
