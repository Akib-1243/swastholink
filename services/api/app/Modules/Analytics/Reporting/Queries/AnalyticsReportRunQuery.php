<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Reporting\Queries;

use App\Modules\Analytics\Reporting\Models\AnalyticsReportRun;
use App\Modules\Analytics\Reporting\Policies\AnalyticsReportRunPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The analytics report run records a user may see.
 *
 * @extends RecordQuery<AnalyticsReportRun>
 */
final class AnalyticsReportRunQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(AnalyticsReportRunPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return AnalyticsReportRun::class;
    }
}
