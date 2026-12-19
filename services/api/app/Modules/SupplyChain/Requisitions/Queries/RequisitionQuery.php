<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Requisitions\Queries;

use App\Modules\SupplyChain\Requisitions\Models\Requisition;
use App\Modules\SupplyChain\Requisitions\Policies\RequisitionPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The requisition records a user may see.
 *
 * @extends RecordQuery<Requisition>
 */
final class RequisitionQuery extends RecordQuery
{
    protected const array FILTERS = [
        'caseId' => 'case_id',
        'workspaceId' => 'workspace_id',
        'warehouseId' => 'warehouse_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(RequisitionPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Requisition::class;
    }
}
