<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\PreventiveHealth\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\PersonalHealth\PreventiveHealth\Models\PreventiveHealthPlan;
use Illuminate\Database\Eloquent\Builder;

/**
 * The patient's own plans, and those of a workspace the patient lets read care plans.
 *
 * @extends CareRecordQuery<PreventiveHealthPlan>
 */
final class PreventiveHealthPlanQuery extends CareRecordQuery
{
    protected const string PATIENT = 'preventive_health_plans.patient_id';

    protected const string WORKSPACE = 'preventive_health_plans.workspace_id';

    protected const ClinicalRecordKind KIND = ClinicalRecordKind::CarePlan;

    protected function records(): Builder
    {
        return PreventiveHealthPlan::query();
    }
}
