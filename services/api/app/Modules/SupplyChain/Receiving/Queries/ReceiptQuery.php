<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Receiving\Queries;

use App\Modules\SupplyChain\Receiving\Models\Receipt;
use App\Modules\SupplyChain\Receiving\Policies\ReceiptPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The receipt records a user may see.
 *
 * @extends RecordQuery<Receipt>
 */
final class ReceiptQuery extends RecordQuery
{
    protected const array FILTERS = [
        'purchaseOrderId' => 'purchase_order_id',
        'warehouseId' => 'warehouse_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ReceiptPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Receipt::class;
    }
}
