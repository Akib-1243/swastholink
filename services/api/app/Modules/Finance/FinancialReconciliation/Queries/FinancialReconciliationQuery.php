<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Queries;

use App\Modules\Finance\FinancialReconciliation\Models\FinancialReconciliation;
use App\Modules\Finance\FinancialReconciliation\Policies\FinancialReconciliationPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The financial reconciliation records a user may see.
 *
 * @extends RecordQuery<FinancialReconciliation>
 */
final class FinancialReconciliationQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'settlementId' => 'settlement_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(FinancialReconciliationPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return FinancialReconciliation::class;
    }
}
