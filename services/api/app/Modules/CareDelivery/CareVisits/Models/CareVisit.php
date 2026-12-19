<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareVisits\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\EpisodeRecord;
use App\Modules\CareDelivery\CareVisits\Enums\CareVisitStatus;
use Illuminate\Support\Carbon;

/**
 * @property string $professional_id
 * @property Carbon $scheduled_at
 * @property Carbon|null $arrived_at
 * @property Carbon|null $finished_at
 * @property string|null $encounter_id
 * @property CareVisitStatus $status
 */
final class CareVisit extends EpisodeRecord
{
    protected $fillable = ['episode_id', 'professional_id', 'scheduled_at', 'arrived_at', 'finished_at', 'encounter_id', 'status', 'address_id'];

    protected $attributes = ['status' => 'planned', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime', 'arrived_at' => 'datetime', 'finished_at' => 'datetime', 'status' => CareVisitStatus::class];
    }
}
