<?php

declare(strict_types=1);

namespace App\Modules\Finance\Estimates\Queries;

use App\Modules\Finance\Estimates\Models\Estimate;
use App\Modules\Finance\Estimates\Policies\EstimatePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The estimate records a user may see.
 *
 * @extends RecordQuery<Estimate>
 */
final class EstimateQuery extends RecordQuery
{
    protected const array FILTERS = [
        'patientId' => 'patient_id',
        'workspaceId' => 'workspace_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(EstimatePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Estimate::class;
    }
}
