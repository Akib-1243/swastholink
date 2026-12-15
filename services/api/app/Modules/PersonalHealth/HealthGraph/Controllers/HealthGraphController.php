<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthGraph\Controllers;

use App\Modules\PersonalHealth\HealthGraph\Services\HealthGraphService;
use App\Modules\PersonalHealth\HealthTimeline\Requests\HealthTimelineRequest;
use App\Modules\PersonalHealth\HealthTimeline\Services\HealthTimelineService;
use Illuminate\Http\JsonResponse;

final class HealthGraphController
{
    public function show(HealthTimelineRequest $request, string $patientId, HealthTimelineService $timeline, HealthGraphService $graph): JsonResponse
    {
        $page = $timeline->page($request, $patientId);

        return response()->json([
            ...$graph->build(array_values($page->items())),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()],
        ]);
    }
}
