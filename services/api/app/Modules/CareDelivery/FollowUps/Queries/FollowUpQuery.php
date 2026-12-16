<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\FollowUps\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\FollowUps\Models\FollowUp;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<FollowUp>
 */
final class FollowUpQuery extends CareRecordQuery
{
    protected const string PATIENT = 'follow_ups.patient_id';

    protected const string WORKSPACE = 'follow_ups.workspace_id';

    protected function records(): Builder
    {
        return FollowUp::query();
    }
}
