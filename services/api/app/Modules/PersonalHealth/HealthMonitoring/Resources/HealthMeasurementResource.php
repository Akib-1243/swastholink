<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Resources;

use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMeasurement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin HealthMeasurement
 */
final class HealthMeasurementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var HealthMeasurement $measurement */
        $measurement = $this->resource;

        return [
            'id' => $measurement->id,
            'version' => $measurement->version,
            'patientId' => $measurement->patient_id,
            'planId' => $measurement->health_monitoring_plan_id,
            'metricType' => $measurement->metric_type->value,
            'metricLabel' => $measurement->metric_type->label(),
            'unit' => $measurement->unit ?? $measurement->metric_type->defaultUnit(),
            'value' => $measurement->value,
            'measuredAt' => $measurement->measured_at?->toIso8601ZuluString(),
            'source' => $measurement->source,
            'notes' => $measurement->notes,
            'createdAt' => $measurement->created_at?->toIso8601ZuluString(),
        ];
    }
}
