<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEscalations\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\EpisodeRecord;
use App\Modules\CareDelivery\CareEscalations\Enums\CareEscalationSeverity;
use App\Modules\CareDelivery\CareEscalations\Enums\CareEscalationStatus;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A worry one member of the team passes to another.
 *
 * @property string $reason_code
 * @property CareEscalationSeverity $severity
 * @property string|null $raised_by
 * @property string|null $assigned_to
 * @property Carbon $raised_at
 * @property Carbon|null $acknowledged_at
 * @property Carbon|null $resolved_at
 * @property CareEscalationStatus $status
 * @property-read User|null $raiser
 * @property-read User|null $assignee
 */
final class CareEscalation extends EpisodeRecord
{
    protected $fillable = ['episode_id', 'reason_code', 'severity', 'raised_by', 'assigned_to', 'raised_at', 'acknowledged_at', 'resolved_at', 'status'];

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['severity' => CareEscalationSeverity::class, 'raised_at' => 'datetime', 'acknowledged_at' => 'datetime',
            'resolved_at' => 'datetime', 'status' => CareEscalationStatus::class];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function raiser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'raised_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
