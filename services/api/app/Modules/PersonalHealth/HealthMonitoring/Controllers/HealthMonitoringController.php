<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Controllers;

use App\Modules\PersonalHealth\HealthMonitoring\Resources\HealthMeasurementResource;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMeasurement;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class HealthMonitoringController
{
    public function measurements(Request $request): JsonResponse
    {
        $filters = $request->validate(['metricType' => 'sometimes|string|max:32']);
        $patient = Patient::query()->where('user_id', $request->user()->id)->where('status', 'active')->first();
        abort_if($patient === null, 403);

        $measurements = HealthMeasurement::query()
            ->with('patient')
            ->where('patient_id', $patient->id)
            ->when(isset($filters['metricType']), fn ($query) => $query->where('metric_code', $filters['metricType']))
            ->orderByDesc('measured_at')
            ->orderBy('id')
            ->paginate(Page::size($request));

        return Page::response($request, $measurements, HealthMeasurementResource::class);
    }
}
