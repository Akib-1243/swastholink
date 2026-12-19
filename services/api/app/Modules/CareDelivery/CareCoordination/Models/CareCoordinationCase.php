<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareCoordination\Models;

use App\Modules\CareDelivery\CareCoordination\Enums\CareCoordinationCaseStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One person in the workspace who keeps a patient's care together.
 *
 * @property string $patient_id
 * @property string $workspace_id
 * @property string|null $episode_id
 * @property string $coordinator_id
 * @property string|null $summary
 * @property Carbon|null $closed_at
 * @property CareCoordinationCaseStatus $status
 * @property-read User|null $coordinator
 */
final class CareCoordinationCase extends CareRecord
{
    protected $fillable = ['patient_id', 'workspace_id', 'episode_id', 'coordinator_id', 'summary', 'closed_at', 'status'];

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['closed_at' => 'datetime', 'status' => CareCoordinationCaseStatus::class];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function coordinator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coordinator_id');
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
