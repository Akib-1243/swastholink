<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\MedicationSupport\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\MedicationSupport\Models\MedicationSupportTask;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<MedicationSupportTask>
 */
final class MedicationSupportTaskQuery extends CareRecordQuery
{
    protected function records(): Builder
    {
        return MedicationSupportTask::query()->select('medication_support_tasks.*')->with(['episode', 'item', 'confirmer.professional'])
            ->join('care_episodes', 'care_episodes.id', '=', 'medication_support_tasks.episode_id');
    }
}
