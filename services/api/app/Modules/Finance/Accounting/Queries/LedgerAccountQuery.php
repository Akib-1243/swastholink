<?php

declare(strict_types=1);

namespace App\Modules\Finance\Accounting\Queries;

use App\Modules\Finance\Accounting\Models\LedgerAccount;
use App\Modules\Finance\Accounting\Policies\LedgerAccountPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The ledger account records a user may see.
 *
 * @extends RecordQuery<LedgerAccount>
 */
final class LedgerAccountQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'parentId' => 'parent_id',
        'accountType' => 'account_type',
    ];

    protected const ?string SEARCH = 'name';

    public function __construct(LedgerAccountPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return LedgerAccount::class;
    }
}
