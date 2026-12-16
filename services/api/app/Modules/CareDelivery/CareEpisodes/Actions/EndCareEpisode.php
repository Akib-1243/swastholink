<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Actions;

use App\Modules\CareDelivery\CareEpisodes\Models\CareEpisode;
use App\Modules\CareDelivery\CareEscalations\Enums\CareEscalationStatus;
use App\Modules\CareDelivery\CareEscalations\Models\CareEscalation;
use App\Modules\CareDelivery\CareVisits\Enums\CareVisitStatus;
use App\Modules\CareDelivery\CareVisits\Models\CareVisit;

/** Checks that nothing is still going on, and gives the end time. Runs while the episode is locked. */
final class EndCareEpisode
{
    /**
     * @return array<string, mixed>
     */
    public function changes(CareEpisode $episode): array
    {
        abort_if(CareVisit::query()->where('episode_id', $episode->id)->where('status', CareVisitStatus::InProgress)->exists(), 409, 'A visit is still in progress.');
        abort_if(CareEscalation::query()->where('episode_id', $episode->id)->where('status', '!=', CareEscalationStatus::Resolved)->exists(), 409, 'An escalation is not resolved yet.');

        return ['ends_at' => now()->max($episode->starts_at)];
    }
}
