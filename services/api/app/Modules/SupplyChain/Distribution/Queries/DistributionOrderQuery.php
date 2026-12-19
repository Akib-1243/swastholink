<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Distribution\Queries;

use App\Modules\SupplyChain\Distribution\Models\DistributionOrder;
use App\Modules\SupplyChain\Distribution\Policies\DistributionOrderPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The distribution order records a user may see.
 *
 * @extends RecordQuery<DistributionOrder>
 */
final class DistributionOrderQuery extends RecordQuery
{
    protected const array FILTERS = [
        'warehouseId' => 'warehouse_id',
        'recipientId' => 'recipient_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(DistributionOrderPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return DistributionOrder::class;
    }
}
