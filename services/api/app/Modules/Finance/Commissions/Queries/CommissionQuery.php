<?php

declare(strict_types=1);

namespace App\Modules\Finance\Commissions\Queries;

use App\Modules\Finance\Commissions\Models\Commission;
use App\Modules\Finance\Commissions\Policies\CommissionPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The commission records a user may see.
 *
 * @extends RecordQuery<Commission>
 */
final class CommissionQuery extends RecordQuery
{
    protected const array FILTERS = [
        'paymentId' => 'payment_id',
        'beneficiaryId' => 'beneficiary_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(CommissionPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Commission::class;
    }
}
