<?php

declare(strict_types=1);

namespace App\Modules\Finance\Ledgers\Models;

use App\Modules\Finance\Ledgers\Enums\JournalEntryStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `journal_entries`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $entry_number
 * @property string $currency
 * @property string $description
 * @property string|null $source_type
 * @property string|null $source_id
 * @property \Illuminate\Support\Carbon $entry_date
 * @property \Illuminate\Support\Carbon|null $posted_at
 * @property string|null $posted_by
 * @property string|null $reverses_id
 * @property JournalEntryStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class JournalEntry extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'journal_entries';

    protected $fillable = [
        'workspace_id',
        'entry_number',
        'currency',
        'description',
        'source_type',
        'source_id',
        'entry_date',
        'posted_at',
        'posted_by',
        'reverses_id',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'posted_at' => 'datetime',
            'version' => 'integer',
            'status' => JournalEntryStatus::class,
        ];
    }
}
