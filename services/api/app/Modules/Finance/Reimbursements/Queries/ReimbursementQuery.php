<?php

declare(strict_types=1);

namespace App\Modules\Finance\Reimbursements\Queries;

use App\Modules\Finance\Reimbursements\Models\Reimbursement;
use App\Modules\Finance\Reimbursements\Policies\ReimbursementPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The reimbursement records a user may see.
 *
 * @extends RecordQuery<Reimbursement>
 */
final class ReimbursementQuery extends RecordQuery
{
    protected const array FILTERS = [
        'claimId' => 'claim_id',
        'paymentId' => 'payment_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ReimbursementPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Reimbursement::class;
    }
}
