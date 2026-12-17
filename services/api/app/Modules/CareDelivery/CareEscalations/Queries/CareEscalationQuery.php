<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEscalations\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\CareEscalations\Models\CareEscalation;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<CareEscalation>
 */
final class CareEscalationQuery extends CareRecordQuery
{
    protected const bool PATIENT_READS = false;

    protected function records(): Builder
    {
        return CareEscalation::query()->select('care_escalations.*')->with(['episode', 'raiser.professional', 'assignee.professional'])
            ->join('care_episodes', 'care_episodes.id', '=', 'care_escalations.episode_id');
    }
}
