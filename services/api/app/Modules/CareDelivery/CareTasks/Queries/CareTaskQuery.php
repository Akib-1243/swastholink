<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTasks\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\CareTasks\Models\CareTask;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<CareTask>
 */
final class CareTaskQuery extends CareRecordQuery
{
    protected function records(): Builder
    {
        return CareTask::query()->select('care_tasks.*')->with(['episode', 'assignee.professional', 'completer.professional'])
            ->join('care_episodes', 'care_episodes.id', '=', 'care_tasks.episode_id');
    }
}
