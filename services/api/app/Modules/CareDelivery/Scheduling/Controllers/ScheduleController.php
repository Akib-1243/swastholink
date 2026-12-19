<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\CareDelivery\Scheduling\Models\ScheduleSlot;
use App\Modules\CareDelivery\Scheduling\Resources\ScheduleSlotResource;
use App\Modules\CareDelivery\Scheduling\Services\ScheduleService;
use App\Shared\Http\Page;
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

    /** The times of one of the professional's own schedules, in order, with what is booked. */
    public function slots(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        abort_unless($care->owned('schedules')->where('schedules.id', $id)->exists(), 404);
        $filters = $request->validate(['status' => ['sometimes', 'nullable', 'in:open,blocked,cancelled']]);
        $slots = ScheduleSlot::query()
            ->join('schedules', 'schedules.id', '=', 'schedule_slots.schedule_id')
            ->where('schedule_slots.schedule_id', $id)
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('schedule_slots.status', $status))
            ->orderBy('schedule_slots.starts_at')->orderBy('schedule_slots.id')
            ->select('schedule_slots.*', 'schedules.visit_mode', 'schedules.fee_minor', 'schedules.currency', 'schedules.facility_id')
            ->paginate(Page::size($request));

        return Page::response($request, $slots, ScheduleSlotResource::class);
    }
}
