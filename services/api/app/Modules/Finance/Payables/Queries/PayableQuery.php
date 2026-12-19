<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payables\Queries;

use App\Modules\Finance\Payables\Models\Payable;
use App\Modules\Finance\Payables\Policies\PayablePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The payable records a user may see.
 *
 * @extends RecordQuery<Payable>
 */
final class PayableQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'counterpartyId' => 'counterparty_id',
        'purchaseOrderId' => 'purchase_order_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(PayablePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Payable::class;
    }
}
