<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Actions;

use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMonitoringPlan;
use App\Modules\PersonalHealth\HealthMonitoring\Policies\HealthMonitoringPlanPolicy;
use App\Modules\PersonalHealth\HealthMonitoring\Requests\StoreHealthMonitoringPlanRequest;
use App\Modules\PersonalHealth\HealthMonitoring\Services\ActiveMonitoringPlan;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class CreateHealthMonitoringPlan
{
    public function __construct(private HealthMonitoringPlanPolicy $policy, private ActiveMonitoringPlan $active) {}

    public function handle(StoreHealthMonitoringPlanRequest $request, User $user): HealthMonitoringPlan
    {
        $patientId = $request->string('patientId')->toString();
        $workspaceId = $request->string('workspaceId')->toString();
        $metric = $request->string('metricCode')->toString();
        abort_unless($this->policy->write($user, $patientId, $workspaceId), 403, 'The patient has not agreed that this workspace adds observations.');
        $this->active->ensureNone($patientId, $workspaceId, $metric);

        return HealthMonitoringPlan::query()->create([
            'patient_id' => $patientId,
            'workspace_id' => $workspaceId,
            'metric_code' => $metric,
            'frequency_text' => $request->validated('frequencyText'),
            'unit_code' => $request->validated('unitCode'),
            'target_low' => $request->validated('targetLow'),
            'target_high' => $request->validated('targetHigh'),
            'starts_on' => $request->validated('startsOn'),
            'ends_on' => $request->validated('endsOn'),
            'ordered_by' => $user->professional?->id,
        ]);
    }
}
