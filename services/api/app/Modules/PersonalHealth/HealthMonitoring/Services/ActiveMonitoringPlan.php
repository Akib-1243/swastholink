<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Services;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\PersonalHealth\HealthMonitoring\Enums\MonitoringPlanStatus;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMonitoringPlan;

/** A workspace follows one metric of a patient with one plan at a time, so a reading never belongs to two. Call inside a transaction. */
final class ActiveMonitoringPlan
{
    public function ensureNone(string $patientId, string $workspaceId, string $metricCode): void
    {
        Patient::query()->lockForUpdate()->findOrFail($patientId);
        abort_if(HealthMonitoringPlan::query()->where('patient_id', $patientId)->where('workspace_id', $workspaceId)->where('metric_code', $metricCode)
            ->where('status', MonitoringPlanStatus::Active)->exists(), 409, 'The workspace already follows this for the patient. End or pause that plan first.');
    }
}
