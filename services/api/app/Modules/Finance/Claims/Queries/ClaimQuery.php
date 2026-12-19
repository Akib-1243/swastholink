<?php

declare(strict_types=1);

namespace App\Modules\Finance\Claims\Queries;

use App\Modules\Finance\Claims\Models\Claim;
use App\Modules\Finance\Claims\Policies\ClaimPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The claim records a user may see.
 *
 * @extends RecordQuery<Claim>
 */
final class ClaimQuery extends RecordQuery
{
    protected const array FILTERS = [
        'coverageId' => 'coverage_id',
        'invoiceId' => 'invoice_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ClaimPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Claim::class;
    }
}
