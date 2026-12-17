<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\PatientEngagement\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\PatientEngagement\Models\PatientEngagementEvent;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends CareRecordQuery<PatientEngagementEvent>
 */
final class PatientEngagementEventQuery extends CareRecordQuery
{
    protected const string PATIENT = 'patient_engagement_events.patient_id';

    protected const string WORKSPACE = 'patient_engagement_events.workspace_id';

    protected const bool PATIENT_READS = false;

    protected function records(): Builder
    {
        return PatientEngagementEvent::query()->with('recorder.professional');
    }
}
