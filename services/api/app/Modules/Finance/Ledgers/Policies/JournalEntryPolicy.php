<?php

declare(strict_types=1);

namespace App\Modules\Finance\Ledgers\Policies;

use App\Modules\Finance\Ledgers\Models\JournalEntry;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a journal entry.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<JournalEntry>
 */
final class JournalEntryPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['reverses_id' => 'journal_entries'];
}
