<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMonitoringPlan;
use Illuminate\Database\Eloquent\Builder;

/**
 * The patient's own plans, and those of a workspace the patient lets read observations.
 *
 * @extends CareRecordQuery<HealthMonitoringPlan>
 */
final class HealthMonitoringPlanQuery extends CareRecordQuery
{
    protected const string PATIENT = 'health_monitoring_plans.patient_id';

    protected const string WORKSPACE = 'health_monitoring_plans.workspace_id';

    protected const ClinicalRecordKind KIND = ClinicalRecordKind::Observation;

    protected function records(): Builder
    {
        return HealthMonitoringPlan::query();
    }
}
