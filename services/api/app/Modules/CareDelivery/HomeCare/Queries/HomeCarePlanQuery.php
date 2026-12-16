<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\HomeCare\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\HomeCare\Models\HomeCarePlan;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<HomeCarePlan>
 */
final class HomeCarePlanQuery extends CareRecordQuery
{
    protected function records(): Builder
    {
        return HomeCarePlan::query()->select('home_care_plans.*')->with('episode')
            ->join('care_episodes', 'care_episodes.id', '=', 'home_care_plans.episode_id');
    }
}
