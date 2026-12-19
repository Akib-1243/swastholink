<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Queries;

use App\Modules\Interoperability\PatientMatching\Models\PatientMatchReview;
use App\Modules\Interoperability\PatientMatching\Policies\PatientMatchReviewPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The patient match review records a user may see.
 *
 * @extends RecordQuery<PatientMatchReview>
 */
final class PatientMatchReviewQuery extends RecordQuery
{
    protected const array FILTERS = [
        'externalSystemId' => 'external_system_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(PatientMatchReviewPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return PatientMatchReview::class;
    }
}
