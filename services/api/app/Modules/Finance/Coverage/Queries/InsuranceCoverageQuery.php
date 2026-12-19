<?php

declare(strict_types=1);

namespace App\Modules\Finance\Coverage\Queries;

use App\Modules\Finance\Coverage\Models\InsuranceCoverage;
use App\Modules\Finance\Coverage\Policies\InsuranceCoveragePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The insurance coverage records a user may see.
 *
 * @extends RecordQuery<InsuranceCoverage>
 */
final class InsuranceCoverageQuery extends RecordQuery
{
    protected const array FILTERS = [
        'patientId' => 'patient_id',
        'insurerId' => 'insurer_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(InsuranceCoveragePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return InsuranceCoverage::class;
    }
}
