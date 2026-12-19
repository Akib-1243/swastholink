<?php

declare(strict_types=1);

namespace App\Modules\Finance\Ledgers\Models;

use App\Modules\Finance\Ledgers\Enums\JournalEntryStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A journal entries moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property Carbon|null $posted_at
 * @property string|null $posted_by
 * @property JournalEntryStatus $status
 * @property int $version
 *
 * @method static Builder<JournalEntry> open()
 */
final class JournalEntry extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'journal_entries';

    protected $fillable = [
        'workspace_id', 'status', 'version',
        'posted_at',
        'posted_by',

    ];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => JournalEntryStatus::class];
    }

    /**
     * @param  Builder<JournalEntry>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', JournalEntryStatus::OPEN);
    }
}
