<?php

declare(strict_types=1);

namespace App\Modules\Finance\Ledgers\Actions;

use App\Modules\Finance\Ledgers\Models\JournalEntry;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Records\ServerValues;
use Illuminate\Support\Carbon;

/**
 * Creates a journal entry. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateJournalEntry
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'workspaceId' => 'workspace_id',
        'currency' => 'currency',
        'description' => 'description',
        'sourceType' => 'source_type',
        'sourceId' => 'source_id',
        'entryDate' => 'entry_date',
        'reversesId' => 'reverses_id',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = [];

    /**
     * The columns behind the fields the body holds. A field left out is left
     * alone, so this also serves a partial change.
     *
     * @param  array<string, mixed>  $input  the validated body
     * @return array<string, mixed>
     */
    public function columns(array $input): array
    {
        $columns = [];
        foreach (self::FIELDS as $field => $column) {
            if (! array_key_exists($field, $input)) {
                continue;
            }
            $value = $input[$field];
            $columns[$column] = $value !== null && in_array($field, self::MOMENTS, true) ? Carbon::parse($value)->utc() : $value;
        }

        return $columns;
    }

    /**
     * Call inside the request's transaction.
     *
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(array $input, User $actor): JournalEntry
    {
        $record = new JournalEntry($this->columns($input));
        $record->entry_number = ServerValues::number('JEX');
        $record->save();

        return $record;
    }
}
