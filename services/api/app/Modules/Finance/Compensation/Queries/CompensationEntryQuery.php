<?php

declare(strict_types=1);

namespace App\Modules\Finance\Compensation\Queries;

use App\Modules\Finance\Compensation\Models\CompensationEntry;
use App\Modules\Finance\Compensation\Policies\CompensationEntryPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The compensation entry records a user may see.
 *
 * @extends RecordQuery<CompensationEntry>
 */
final class CompensationEntryQuery extends RecordQuery
{
    protected const array FILTERS = [
        'membershipId' => 'membership_id',
        'component' => 'component',
    ];

    protected const ?string SEARCH = null;

    public function __construct(CompensationEntryPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return CompensationEntry::class;
    }
}
