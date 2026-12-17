<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Controllers;

use App\Modules\PersonalHealth\HealthMonitoring\Resources\HealthMeasurementResource;
use App\Modules\PersonalHealth\HealthMonitoring\Resources\HealthMonitoringPlanResource;
use App\Modules\PersonalHealth\HealthMonitoring\Services\HealthMonitoringService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** A patient's own health monitoring plans and the values recorded against them. */
final class HealthMonitoringController
{
    public function index(Request $request, HealthMonitoringService $service): JsonResponse
    {
        $filters = $request->validate(['metricType' => 'sometimes|string|max:32']);
        $page = $service->paginatePlans($request->user(), Page::size($request), $filters['metricType'] ?? null);

        return Page::response($request, $page, HealthMonitoringPlanResource::class);
    }

    public function measurements(Request $request, HealthMonitoringService $service): JsonResponse
    {
        $filters = $request->validate(['metricType' => 'sometimes|string|max:32']);
        $page = $service->paginateMeasurements($request->user(), Page::size($request), $filters['metricType'] ?? null);

        return Page::response($request, $page, HealthMeasurementResource::class);
    }

    public function show(Request $request, HealthMonitoringService $service, string $id): JsonResponse
    {
        $plan = $service->findPlan($request->user(), $id);
        $measurements = $service->measurementsForPlan($plan, Page::size($request));

        return response()->json([
            'plan' => (new HealthMonitoringPlanResource($plan))->resolve($request),
            'measurements' => HealthMeasurementResource::collection($measurements->items())->resolve($request),
            'meta' => [
                'page' => $measurements->currentPage(),
                'perPage' => $measurements->perPage(),
                'total' => $measurements->total(),
            ],
        ]);
    }
}
