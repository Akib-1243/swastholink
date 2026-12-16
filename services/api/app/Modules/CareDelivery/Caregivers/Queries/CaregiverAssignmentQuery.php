<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Caregivers\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\Caregivers\Models\CaregiverAssignment;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<CaregiverAssignment>
 */
final class CaregiverAssignmentQuery extends CareRecordQuery
{
    protected function records(): Builder
    {
        return CaregiverAssignment::query()->select('caregiver_assignments.*')->with(['episode', 'caregiver.professional'])
            ->join('care_episodes', 'care_episodes.id', '=', 'caregiver_assignments.episode_id');
    }
}
