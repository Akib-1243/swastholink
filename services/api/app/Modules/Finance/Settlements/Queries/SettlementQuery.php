<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Queries;

use App\Modules\Finance\Settlements\Models\Settlement;
use App\Modules\Finance\Settlements\Policies\SettlementPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The settlement records a user may see.
 *
 * @extends RecordQuery<Settlement>
 */
final class SettlementQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(SettlementPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Settlement::class;
    }
}
