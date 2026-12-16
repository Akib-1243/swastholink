<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Appointments\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\CareDelivery\Scheduling\Services\ScheduleService;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

final class AppointmentController
{
    public function __construct(private NotificationService $notifications) {}

    public function index(Request $request, ProviderCare $care, ?string $id = null): JsonResponse
    {
        $data = $request->validate(['status' => 'sometimes|in:pending,confirmed,cancelled', 'upcoming' => 'sometimes|boolean',
            'patientId' => 'sometimes|uuid', 'day' => 'sometimes|date_format:Y-m-d']);
        $query = $care->appointments()
            ->when($data['status'] ?? null, fn ($q, $value) => $q->where('appointments.status', $value))
            ->when($data['patientId'] ?? null, fn ($q, $value) => $q->where('appointments.patient_id', $value))
            ->when($request->boolean('upcoming'), fn ($q) => $q->where('starts_at', '>=', now())->where('appointments.status', '!=', 'cancelled'));

        if (isset($data['day'])) {
            $day = Carbon::parse($data['day'], 'Asia/Dhaka')->startOfDay()->utc();
            $query->where('starts_at', '>=', $day)->where('starts_at', '<', $day->copy()->addDay());
        }

        return $care->respond($query->orderBy('starts_at', isset($data['day']) || $request->boolean('upcoming') ? 'asc' : 'desc'), $id);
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
        abort_if($row->status === 'cancelled' || Carbon::parse($row->starts_at)->isPast(), 409);
        if ($action === 'confirm') {
            abort_unless($row->status === 'pending', 409);
            $care->change('appointments', $id, ['status' => 'confirmed']);
        } else {
            $changes = $action === 'cancel' ? ['status' => 'cancelled']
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

    private function reserve(Request $request, ProviderCare $care, ScheduleService $schedules, string $patient): string
    {
        $id = $request->validate(['scheduleId' => 'required|uuid'])['scheduleId'];
        $schedules->reserve($care, $id, $patient);

        return $id;
    }
}
