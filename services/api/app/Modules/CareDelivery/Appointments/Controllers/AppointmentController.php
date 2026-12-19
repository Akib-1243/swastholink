<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Appointments\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\CareDelivery\Scheduling\Services\ScheduleService;
use App\Modules\CareDelivery\Scheduling\Services\SlotBookingService;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

final class AppointmentController
{
    public function __construct(
        private NotificationService $notifications,
        private SlotBookingService $slots,
    ) {}

    public function index(Request $request, ProviderCare $care, ?string $id = null): JsonResponse
    {
        $data = $request->validate(['status' => 'sometimes|in:pending,requested,confirmed,checked_in,completed,cancelled,no_show', 'upcoming' => 'sometimes|boolean',
            'patientId' => 'sometimes|uuid', 'day' => 'sometimes|date_format:Y-m-d']);
        // Both joined tables have starts_at and status, so every reference is
        // qualified, and the effective time falls back to the schedule's for
        // appointments booked before slots existed.
        $at = ProviderCare::EFFECTIVE_STARTS_AT;
        $query = $care->appointments()
            ->when($data['status'] ?? null, fn ($q, $value) => $q->where('appointments.status', $value))
            ->when($data['patientId'] ?? null, fn ($q, $value) => $q->where('appointments.patient_id', $value))
            ->when($request->boolean('upcoming'), fn ($q) => $q->whereRaw("$at >= ?", [now()])->where('appointments.status', '!=', 'cancelled'));

        if (isset($data['day'])) {
            $day = Carbon::parse($data['day'], 'Asia/Dhaka')->startOfDay()->utc();
            $query->whereRaw("$at >= ?", [$day])->whereRaw("$at < ?", [$day->copy()->addDay()]);
        }

        return $care->respond($query->orderByRaw("$at ".((isset($data['day']) || $request->boolean('upcoming')) ? 'asc' : 'desc')), $id);
    }

    public function store(Request $request, ProviderCare $care, ScheduleService $schedules): JsonResponse
    {
        $patient = $request->validate(['patientId' => 'required|uuid'])['patientId'];
        $care->patients->visibleTo($request->user(), $care->workspace)->findOrFail($patient);
        $schedule = $this->reserve($request, $care, $schedules, $patient);
        $id = $care->create('appointments', ['patient_id' => $patient, 'schedule_id' => $schedule]);
        $this->notifications->toPatient($patient, NotificationTemplate::AppointmentBooked, 'appointment', $id);

        return $care->respond($care->appointments(), $id, 201);
    }

    public function transition(Request $request, ProviderCare $care, ScheduleService $schedules, string $id, string $action): JsonResponse
    {
        $row = $care->appointments()->where('appointments.id', $id)->firstOrFail();
        abort_if($row->status === 'cancelled' || Carbon::parse($row->starts_at ?? $row->schedule_starts_at)->isPast(), 409);
        if ($action === 'confirm') {
            // `requested` comes from a slot plan that needs approval; `pending` from the one-off path.
            abort_unless(in_array($row->status, ['pending', 'requested'], true), 409);
            $care->change('appointments', $id, ['status' => 'confirmed']);
        } elseif ($row->slot_id !== null) {
            $this->leaveSlot($request, $care, $schedules, $row, $action);
        } else {
            $changes = $action === 'cancel' ? ['status' => 'cancelled', 'cancelled_at' => now(), 'cancelled_by' => $request->user()->getKey()]
                : ['status' => 'pending', 'schedule_id' => $this->reserve($request, $care, $schedules, $row->patient_id)];
            $care->change('appointments', $id, $changes);
            $schedules->release($care, $row->schedule_id);
        }
        $this->notifications->toPatient($row->patient_id, match ($action) {
            'confirm' => NotificationTemplate::AppointmentConfirmed,
            'cancel' => NotificationTemplate::AppointmentCancelled,
            default => NotificationTemplate::AppointmentRescheduled,
        }, 'appointment', $id);

        return $care->respond($care->appointments(), $id);
    }

    /**
     * Cancels or moves an appointment that was booked on a generated slot.
     *
     * The place goes back to the slot. A move goes to a one-off time, so the slot's
     * own time, serial and link are cleared and the time is read from the new
     * schedule again. The plan row itself is never freed: it is not a bookable time.
     */
    private function leaveSlot(Request $request, ProviderCare $care, ScheduleService $schedules, object $row, string $action): void
    {
        $changes = $action === 'cancel'
            ? ['status' => 'cancelled', 'cancelled_at' => now(), 'cancelled_by' => $request->user()->getKey()]
            : ['status' => 'pending', 'schedule_id' => $this->reserve($request, $care, $schedules, $row->patient_id),
                'slot_id' => null, 'starts_at' => null, 'ends_at' => null, 'serial_number' => null];
        $care->change('appointments', $row->id, $changes);
        $this->slots->releasePlace($row->slot_id);
    }

    private function reserve(Request $request, ProviderCare $care, ScheduleService $schedules, string $patient): string
    {
        $id = $request->validate(['scheduleId' => 'required|uuid'])['scheduleId'];
        $schedules->reserve($care, $id, $patient);

        return $id;
    }
}
