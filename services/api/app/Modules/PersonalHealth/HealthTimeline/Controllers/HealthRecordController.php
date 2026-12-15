<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthTimeline\Controllers;

use App\Modules\PersonalHealth\HealthTimeline\Requests\HealthTimelineRequest;
use App\Modules\PersonalHealth\HealthTimeline\Resources\HealthRecordResource;
use App\Modules\PersonalHealth\HealthTimeline\Services\HealthTimelineService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;

/** A patient's health records over time. */
final class HealthRecordController
{
    public function index(HealthTimelineRequest $request, string $patientId, HealthTimelineService $timeline): JsonResponse
    {
        return Page::response($request, $timeline->page($request, $patientId), HealthRecordResource::class);
    }
}
