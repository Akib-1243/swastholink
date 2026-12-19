<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTasks\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\EpisodeRecord;
use App\Modules\CareDelivery\CareTasks\Enums\CareTaskStatus;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string|null $assigned_to
 * @property string $title
 * @property string|null $details
 * @property Carbon|null $due_at
 * @property Carbon|null $completed_at
 * @property string|null $completed_by
 * @property CareTaskStatus $status
 * @property-read User|null $assignee
 * @property-read User|null $completer
 */
final class CareTask extends EpisodeRecord
{
    protected $fillable = ['episode_id', 'assigned_to', 'title', 'details', 'due_at', 'completed_at', 'completed_by', 'status'];

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['due_at' => 'datetime', 'completed_at' => 'datetime', 'status' => CareTaskStatus::class];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function completer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }
}
