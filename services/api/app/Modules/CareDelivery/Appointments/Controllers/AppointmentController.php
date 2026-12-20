<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Appointments\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\CareDelivery\Scheduling\Services\ScheduleService;
use App\Modules\CareDelivery\Scheduling\Services\SlotBookingService;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Services\NotificationService;
use App\Modules\SharedServices\Notifications\Services\OutboxService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

final class AppointmentController
{
    public function __construct(
        private NotificationService $notifications,
        private SlotBookingService $slots,
        private OutboxService $outbox,
    ) {}

    public function index(Request $request, ProviderCare $care, ?string $id = null): JsonResponse
    {
        // `status` takes one state or several separated by commas, e.g. `pending,requested` for the request list.
        $data = $request->validate(['status' => ['sometimes', 'regex:/^(pending|requested|confirmed|checked_in|completed|cancelled|no_show|declined)(,(pending|requested|confirmed|checked_in|completed|cancelled|no_show|declined))*$/'], 'upcoming' => 'sometimes|boolean',
            'patientId' => 'sometimes|uuid', 'day' => 'sometimes|date_format:Y-m-d']);
        // Both joined tables have starts_at and status, so every reference is
        // qualified, and the effective time falls back to the schedule's for
        // appointments booked before slots existed.
        $at = ProviderCare::EFFECTIVE_STARTS_AT;
        $query = $care->appointments()
            ->when($data['status'] ?? null, fn ($q, $value) => $q->whereIn('appointments.status', explode(',', $value)))
            ->when($data['patientId'] ?? null, fn ($q, $value) => $q->where('appointments.patient_id', $value))
            ->when($request->boolean('upcoming'), fn ($q) => $q->whereRaw("$at >= ?", [now()])->whereNotIn('appointments.status', ['cancelled', 'declined']));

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

    /** States after which nothing more happens to an appointment. */
    private const CLOSED = ['cancelled', 'declined', 'completed', 'no_show'];

    /**
     * One provider action on an appointment (owner decisions, 19 December 2026):
     *
     *  - confirm and decline answer a request, before the visit starts;
     *  - check-in records arrival, on the day of the visit in Dhaka;
     *  - complete and no-show close the visit, only once it has started;
     *  - cancel and reschedule work before the visit starts. Reschedule takes
     *    either `slotId` (another open time of the same professional) or the
     *    older `scheduleId`. The patient is told, with no approval step.
     */
    public function transition(Request $request, ProviderCare $care, ScheduleService $schedules, string $id, string $action): JsonResponse
    {
        $row = $care->appointments()->where('appointments.id', $id)->lockForUpdate()->firstOrFail();
        abort_if(in_array($row->status, self::CLOSED, true), 409, 'This appointment is closed.');
        $startsAt = Carbon::parse($row->starts_at ?? $row->schedule_starts_at);

        match ($action) {
            'complete', 'no-show' => abort_unless($startsAt->isPast(), 409, 'The visit has not started yet.'),
            'check-in' => abort_unless($startsAt->copy()->setTimezone('Asia/Dhaka')->isSameDay(now('Asia/Dhaka')), 409, 'Check in on the day of the visit.'),
            default => abort_if($startsAt->isPast(), 409, 'The visit has already started.'),
        };

        $result = $id;
        if ($action === 'confirm') {
            // `requested` comes from a slot plan that needs approval; `pending` from the one-off path.
            abort_unless(in_array($row->status, ['pending', 'requested'], true), 409);
            $care->change('appointments', $id, ['status' => 'confirmed']);
            $this->outbox->record('appointment.confirmed', 'appointment', $id, ['appointmentId' => $id], workspaceId: $row->workspace_id);
        } elseif ($action === 'decline') {
            abort_unless(in_array($row->status, ['pending', 'requested'], true), 409, 'Only a request can be declined.');
            $care->change('appointments', $id, ['status' => 'declined']);
            $this->giveBack($care, $schedules, $row);
        } elseif ($action === 'check-in') {
            abort_unless($row->status === 'confirmed', 409, 'Only a confirmed appointment can be checked in.');
            $care->change('appointments', $id, ['status' => 'checked_in']);
        } elseif ($action === 'complete') {
            abort_unless(in_array($row->status, ['confirmed', 'checked_in'], true), 409, 'Only a confirmed or checked-in appointment can be completed.');
            $care->change('appointments', $id, ['status' => 'completed']);
        } elseif ($action === 'no-show') {
            abort_unless($row->status === 'confirmed', 409, 'Only a confirmed appointment can be marked as a no-show.');
            $care->change('appointments', $id, ['status' => 'no_show']);
        } elseif ($action === 'reschedule' && $request->filled('slotId')) {
            $slot = $request->validate(['slotId' => 'required|uuid', 'version' => 'required|integer|min:1']);
            abort_unless((int) $row->version === (int) $slot['version'], 409);
            // The provider chose the new time, so it is confirmed straight away.
            $result = $this->slots->moveToSlot($request, $row, $slot['slotId'], 'confirmed');
            $care->log($result, true);
        } elseif ($row->slot_id !== null) {
            $this->leaveSlot($request, $care, $schedules, $row, $action);
        } else {
            $changes = $action === 'cancel' ? ['status' => 'cancelled', 'cancelled_at' => now(), 'cancelled_by' => $request->user()->getKey()]
                : ['status' => 'pending', 'schedule_id' => $this->reserve($request, $care, $schedules, $row->patient_id, $row->id)];
            $care->change('appointments', $id, $changes);
            $schedules->release($care, $row->schedule_id);
        }

        if ($action === 'cancel') {
            $this->outbox->record('appointment.cancelled', 'appointment', $id, ['appointmentId' => $id], workspaceId: $row->workspace_id);
        } elseif ($action === 'complete') {
            $this->outbox->record('appointment.completed', 'appointment', $id, ['appointmentId' => $id], workspaceId: $row->workspace_id);
        }

        $template = match ($action) {
            'confirm' => NotificationTemplate::AppointmentConfirmed,
            'decline' => NotificationTemplate::AppointmentDeclined,
            'cancel' => NotificationTemplate::AppointmentCancelled,
            'reschedule' => NotificationTemplate::AppointmentRescheduled,
            default => null,
        };
        if ($template !== null) {
            $this->notifications->toPatient($row->patient_id, $template, 'appointment', $result);
        }

        return $care->respond($care->appointments(), $result, $result === $id ? 200 : 201);
    }

    /** Frees the time a declined request was holding. */
    private function giveBack(ProviderCare $care, ScheduleService $schedules, object $row): void
    {
        if ($row->slot_id !== null) {
            $this->slots->releasePlace($row->slot_id);
        } else {
            $schedules->release($care, $row->schedule_id);
        }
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
            : ['status' => 'pending', 'schedule_id' => $this->reserve($request, $care, $schedules, $row->patient_id, $row->id),
                'slot_id' => null, 'starts_at' => null, 'ends_at' => null, 'serial_number' => null];
        $care->change('appointments', $row->id, $changes);
        $this->slots->releasePlace($row->slot_id);
    }

    private function reserve(Request $request, ProviderCare $care, ScheduleService $schedules, string $patient, ?string $ignoringAppointmentId = null): string
    {
        $id = $request->validate(['scheduleId' => 'required|uuid'])['scheduleId'];
        $schedules->reserve($care, $id, $patient, $ignoringAppointmentId);

        return $id;
    }
}
