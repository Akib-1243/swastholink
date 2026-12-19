<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\StockTransfers\Queries;

use App\Modules\SupplyChain\StockTransfers\Models\StockTransfer;
use App\Modules\SupplyChain\StockTransfers\Policies\StockTransferPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The stock transfer records a user may see.
 *
 * @extends RecordQuery<StockTransfer>
 */
final class StockTransferQuery extends RecordQuery
{
    protected const array FILTERS = [
        'fromWarehouseId' => 'from_warehouse_id',
        'toWarehouseId' => 'to_warehouse_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(StockTransferPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return StockTransfer::class;
    }
}
