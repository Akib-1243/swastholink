<?php

declare(strict_types=1);

namespace App\Modules\Finance\Ledgers\Queries;

use App\Modules\Finance\Ledgers\Models\JournalEntry;
use App\Modules\Finance\Ledgers\Policies\JournalEntryPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The journal entry records a user may see.
 *
 * @extends RecordQuery<JournalEntry>
 */
final class JournalEntryQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'reversesId' => 'reverses_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(JournalEntryPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return JournalEntry::class;
    }
}
