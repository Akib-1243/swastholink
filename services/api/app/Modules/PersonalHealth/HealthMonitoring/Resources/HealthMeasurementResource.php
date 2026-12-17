<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Resources;

use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMeasurement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
            'planId' => $measurement->plan_id,
            'metricCode' => $measurement->metric_code,
            'value' => (float) $measurement->value_numeric,
            'valueSecond' => $measurement->value_second === null ? null : (float) $measurement->value_second,
            'unitCode' => $measurement->unit_code,
            'measuredAt' => $measurement->measured_at->toIso8601ZuluString(),
            'source' => $measurement->source->value,
            'deviceLabel' => $measurement->device_label,
            'recordedByPatient' => $measurement->patient->user_id === $measurement->recorded_by,
        ];
    }
}
