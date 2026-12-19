<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReporting\Queries;

use App\Modules\Finance\FinancialReporting\Models\FinancialReportRun;
use App\Modules\Finance\FinancialReporting\Policies\FinancialReportRunPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The financial report run records a user may see.
 *
 * @extends RecordQuery<FinancialReportRun>
 */
final class FinancialReportRunQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(FinancialReportRunPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return FinancialReportRun::class;
    }
}
