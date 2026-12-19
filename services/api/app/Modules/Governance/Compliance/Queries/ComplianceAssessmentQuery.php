<?php

declare(strict_types=1);

namespace App\Modules\Governance\Compliance\Queries;

use App\Modules\Governance\Compliance\Models\ComplianceAssessment;
use App\Modules\Governance\Compliance\Policies\ComplianceAssessmentPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The compliance assessment records a user may see.
 *
 * @extends RecordQuery<ComplianceAssessment>
 */
final class ComplianceAssessmentQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'result' => 'result',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ComplianceAssessmentPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ComplianceAssessment::class;
    }
}
