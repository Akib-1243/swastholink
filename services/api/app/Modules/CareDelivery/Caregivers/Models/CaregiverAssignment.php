<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Caregivers\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\EpisodeRecord;
use App\Modules\CareDelivery\Caregivers\Enums\CaregiverAssignmentStatus;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A professional of the workspace who cares for the patient in this episode. A family member cannot be named yet.
 *
 * @property string $caregiver_user_id
 * @property string $role_code
 * @property Carbon $starts_on
 * @property Carbon|null $ends_on
 * @property CaregiverAssignmentStatus $status
 * @property-read User|null $caregiver
 */
final class CaregiverAssignment extends EpisodeRecord
{
    protected $fillable = ['episode_id', 'caregiver_user_id', 'role_code', 'starts_on', 'ends_on', 'status', 'relationship_id'];

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['starts_on' => 'date:Y-m-d', 'ends_on' => 'date:Y-m-d', 'status' => CaregiverAssignmentStatus::class];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function caregiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'caregiver_user_id');
    }
}
