<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\PatientEngagement\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\PatientEngagement\Enums\EngagementChannel;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One contact with a patient. It is never changed or deleted, so it has no status and no version.
 *
 * @property string $patient_id
 * @property string $workspace_id
 * @property EngagementChannel $channel
 * @property string $event_type
 * @property Carbon $occurred_at
 * @property string|null $recorded_by
 * @property-read User|null $recorder
 */
final class PatientEngagementEvent extends CareRecord
{
    public const null UPDATED_AT = null;

    protected $fillable = ['patient_id', 'workspace_id', 'channel', 'event_type', 'occurred_at', 'recorded_by'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['channel' => EngagementChannel::class, 'occurred_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function patientId(): string
    {
        return $this->patient_id;
    }

    public function workspaceId(): string
    {
        return $this->workspace_id;
    }
}
