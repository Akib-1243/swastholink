<?php

declare(strict_types=1);

namespace App\Modules\Finance\Refunds\Queries;

use App\Modules\Finance\Refunds\Models\Refund;
use App\Modules\Finance\Refunds\Policies\RefundPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The refund records a user may see.
 *
 * @extends RecordQuery<Refund>
 */
final class RefundQuery extends RecordQuery
{
    protected const array FILTERS = [
        'paymentId' => 'payment_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(RefundPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Refund::class;
    }
}
