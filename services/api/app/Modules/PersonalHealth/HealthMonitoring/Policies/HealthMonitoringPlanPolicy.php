<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Policies;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMonitoringPlan;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

final class HealthMonitoringPlanPolicy
{
    public function __construct(private ConsentEvaluationService $consents) {}

    /** A verified professional of the workspace whom the patient lets add observations. */
    public function write(User $actor, string $patientId, string $workspaceId): bool
    {
        return $this->consents->mayWrite($actor, $patientId, $workspaceId, ClinicalRecordKind::Observation);
    }

    /** The patient measures at home. A clinician may write down what the patient tells. */
    public function measure(User $actor, HealthMonitoringPlan $plan): bool
    {
        return Patient::query()->whereKey($plan->patient_id)->where('user_id', $actor->id)->exists() || $this->write($actor, $plan->patient_id, $plan->workspace_id);
    }
}
