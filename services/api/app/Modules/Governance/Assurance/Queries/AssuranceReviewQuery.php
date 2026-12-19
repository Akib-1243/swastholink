<?php

declare(strict_types=1);

namespace App\Modules\Governance\Assurance\Queries;

use App\Modules\Governance\Assurance\Models\AssuranceReview;
use App\Modules\Governance\Assurance\Policies\AssuranceReviewPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The assurance review records a user may see.
 *
 * @extends RecordQuery<AssuranceReview>
 */
final class AssuranceReviewQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'outcome' => 'outcome',
    ];

    protected const ?string SEARCH = null;

    public function __construct(AssuranceReviewPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return AssuranceReview::class;
    }
}
