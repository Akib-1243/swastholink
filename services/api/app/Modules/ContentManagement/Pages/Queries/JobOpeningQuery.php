<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Queries;

use App\Modules\ContentManagement\Pages\Models\JobOpening;
use App\Modules\ContentManagement\Pages\Policies\JobOpeningPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The job opening records a user may see.
 *
 * @extends RecordQuery<JobOpening>
 */
final class JobOpeningQuery extends RecordQuery
{
    protected const array FILTERS = [
        'publicationStatus' => 'publication_status',
    ];

    protected const ?string SEARCH = 'title';

    public function __construct(JobOpeningPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return JobOpening::class;
    }
}
