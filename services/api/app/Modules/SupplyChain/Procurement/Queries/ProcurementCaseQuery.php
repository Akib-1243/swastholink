<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Procurement\Queries;

use App\Modules\SupplyChain\Procurement\Models\ProcurementCase;
use App\Modules\SupplyChain\Procurement\Policies\ProcurementCasePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The procurement case records a user may see.
 *
 * @extends RecordQuery<ProcurementCase>
 */
final class ProcurementCaseQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
    ];

    protected const ?string SEARCH = 'title';

    public function __construct(ProcurementCasePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ProcurementCase::class;
    }
}
