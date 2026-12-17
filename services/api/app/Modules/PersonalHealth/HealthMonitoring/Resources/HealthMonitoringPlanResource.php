<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMonitoringPlan;

final class HealthMonitoringPlanResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var HealthMonitoringPlan $plan */
        $plan = $this->resource;

        return [
            'patientId' => $plan->patient_id,
            'workspaceId' => $plan->workspace_id,
            'metricCode' => $plan->metric_code,
            'frequencyText' => $plan->frequency_text,
            'unitCode' => $plan->unit_code,
            'targetLow' => $plan->target_low === null ? null : (float) $plan->target_low,
            'targetHigh' => $plan->target_high === null ? null : (float) $plan->target_high,
            'startsOn' => $plan->starts_on->toDateString(),
            'endsOn' => $plan->ends_on?->toDateString(),
            'orderedByProfessionalId' => $plan->ordered_by,
            // Only when one plan is read.
            ...($plan->relationLoaded('measurements') ? ['measurements' => HealthMeasurementResource::collection($plan->measurements)->resolve()] : []),
        ];
    }
}
