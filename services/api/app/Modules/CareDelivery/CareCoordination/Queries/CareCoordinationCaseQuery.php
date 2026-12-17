<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareCoordination\Queries;

use App\Modules\CareDelivery\CareCoordination\Models\CareCoordinationCase;
use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<CareCoordinationCase>
 */
final class CareCoordinationCaseQuery extends CareRecordQuery
{
    protected const string PATIENT = 'care_coordination_cases.patient_id';

    protected const string WORKSPACE = 'care_coordination_cases.workspace_id';

    protected const bool PATIENT_READS = false;

    protected function records(): Builder
    {
        return CareCoordinationCase::query()->with('coordinator.professional');
    }
}
