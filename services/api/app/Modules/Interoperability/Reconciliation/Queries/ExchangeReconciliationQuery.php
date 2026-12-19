<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Reconciliation\Queries;

use App\Modules\Interoperability\Reconciliation\Models\ExchangeReconciliation;
use App\Modules\Interoperability\Reconciliation\Policies\ExchangeReconciliationPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The exchange reconciliation records a user may see.
 *
 * @extends RecordQuery<ExchangeReconciliation>
 */
final class ExchangeReconciliationQuery extends RecordQuery
{
    protected const array FILTERS = [
        'exchangeId' => 'exchange_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ExchangeReconciliationPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ExchangeReconciliation::class;
    }
}
