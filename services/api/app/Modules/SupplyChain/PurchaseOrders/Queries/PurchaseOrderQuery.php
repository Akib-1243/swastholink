<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Queries;

use App\Modules\SupplyChain\PurchaseOrders\Models\PurchaseOrder;
use App\Modules\SupplyChain\PurchaseOrders\Policies\PurchaseOrderPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The purchase order records a user may see.
 *
 * @extends RecordQuery<PurchaseOrder>
 */
final class PurchaseOrderQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'caseId' => 'case_id',
        'requisitionId' => 'requisition_id',
        'supplierId' => 'supplier_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(PurchaseOrderPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return PurchaseOrder::class;
    }
}
