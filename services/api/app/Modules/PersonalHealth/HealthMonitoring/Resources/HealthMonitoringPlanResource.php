<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Resources;

use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMonitoringPlan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin HealthMonitoringPlan
 */
final class HealthMonitoringPlanResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var HealthMonitoringPlan $plan */
        $plan = $this->resource;

        return [
            'id' => $plan->id,
            'version' => $plan->version,
            'patientId' => $plan->patient_id,
            'name' => $plan->name,
            'metricType' => $plan->metric_type->value,
            'metricLabel' => $plan->metric_type->label(),
            'unit' => $plan->unit ?? $plan->metric_type->defaultUnit(),
            'targetValue' => $plan->target_value,
            'targetDirection' => $plan->target_direction->value,
            'targetLabel' => $plan->target_direction->label(),
            'frequencyDays' => $plan->frequency_days,
            'startedAt' => $plan->started_at?->toIso8601ZuluString(),
            'endedAt' => $plan->ended_at?->toIso8601ZuluString(),
            'notes' => $plan->notes,
            'createdAt' => $plan->created_at?->toIso8601ZuluString(),
        ];
    }
}
