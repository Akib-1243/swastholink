<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\CareDelivery\Scheduling\Services\ScheduleService;
use App\Shared\Http\Timestamp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ScheduleController
{
    public function index(Request $request, ProviderCare $care, ScheduleService $schedules, ?string $id = null): JsonResponse
    {
        abort_if($care->professional === null, 403);
        $day = $id === null ? ($request->validate(['day' => 'sometimes|date_format:Y-m-d'])['day'] ?? null) : null;

        return $care->respond($schedules->listing($care, $id === null, $request->boolean('available'), $day), $id);
    }

    public function store(Request $request, ProviderCare $care, ScheduleService $schedules): JsonResponse
    {
        $data = $request->validate(['startsAt' => ['required', ...Timestamp::RULES, 'after:now']]);
        $id = $schedules->create($care, $data['startsAt']);

        return $care->respond($care->owned('schedules'), $id, 201);
    }

    public function update(Request $request, ProviderCare $care, ScheduleService $schedules, string $id): JsonResponse
    {
        $request->validate(['available' => 'required|boolean']);
        $schedules->setAvailability($care, $id, $request->boolean('available'));

        return $care->respond($care->owned('schedules'), $id);
    }
}
