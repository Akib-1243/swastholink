<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMonitoringPlan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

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

    public function linkRules(Model $record): array
    {
        return [...parent::linkRules($record), 'metricType' => ['sometimes', 'nullable', 'string', 'max:32']];
    }

    protected function links(Model $record): array
    {
        return [...parent::links($record), 'metricType' => 'health_monitoring_plans.metric_code'];
    }
}
