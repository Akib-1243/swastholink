<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareVisits\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\CareVisits\Models\CareVisit;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<CareVisit>
 */
final class CareVisitQuery extends CareRecordQuery
{
    protected function records(): Builder
    {
        return CareVisit::query()->select('care_visits.*')->with('episode')
            ->join('care_episodes', 'care_episodes.id', '=', 'care_visits.episode_id');
    }
}
