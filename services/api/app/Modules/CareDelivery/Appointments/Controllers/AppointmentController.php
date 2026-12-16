<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Appointments\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Shared\Http\Timestamp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

final class AppointmentController
{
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

    public function schedules(Request $request, ProviderCare $care, ?string $id = null): JsonResponse
    {
        $slots = $care->owned('schedules')->select('schedules.*')->addSelect([
            'booked' => DB::table('appointments')->selectRaw('count(*)')->whereColumn('schedule_id', 'schedules.id')->where('status', '!=', 'cancelled'),
        ])->orderBy('starts_at');
        if ($id === null) {
            $slots->where('starts_at', '>', now())->when($request->boolean('available'), fn ($q) => $q->where('available', true));
            $date = $request->validate(['day' => 'sometimes|date_format:Y-m-d'])['day'] ?? null;
            if ($date !== null) {
                $day = Carbon::parse($date, 'Asia/Dhaka')->startOfDay()->utc();
                $slots->where('starts_at', '>=', $day)->where('starts_at', '<', $day->copy()->addDay());
            }
        }

        return $care->respond($slots, $id);
    }

    public function schedule(Request $request, ProviderCare $care): JsonResponse
    {
        $data = $request->validate(['startsAt' => ['required', ...Timestamp::RULES, 'after:now']]);
        $start = Carbon::parse($data['startsAt'])->utc();
        abort_unless($start->minute % 30 === 0 && $start->second === 0 && $start->micro === 0, 422);
        abort_if($care->professional === null, 403);
        DB::table('professionals')->where('id', $care->professional)->lockForUpdate()->firstOrFail();
        abort_if(DB::table('schedules')->where('professional_id', $care->professional)->where('starts_at', $start)->exists(), 409);
        $id = $care->create('schedules', ['starts_at' => $start]);

        return $care->respond($care->owned('schedules'), $id, 201);
    }

    public function updateSchedule(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $request->validate(['available' => 'required|boolean']);
        $care->owned('schedules')->where('id', $id)->where('starts_at', '>', now())->lockForUpdate()->firstOrFail();
        abort_if(DB::table('appointments')->where('schedule_id', $id)->where('status', '!=', 'cancelled')->exists(), 409);
        $care->change('schedules', $id, ['available' => $request->boolean('available')]);

        return $care->respond($care->owned('schedules'), $id);
    }

    public function store(Request $request, ProviderCare $care): JsonResponse
    {
        $patient = $request->validate(['patientId' => 'required|uuid'])['patientId'];
        $care->patients->visibleTo($request->user(), $care->workspace)->findOrFail($patient);
        $schedule = $this->reserve($request, $care, $patient);
        $id = $care->create('appointments', ['patient_id' => $patient, 'schedule_id' => $schedule]);

        return $care->respond($care->appointments(), $id, 201);
    }

    public function transition(Request $request, ProviderCare $care, string $id, string $action): JsonResponse
    {
        $row = $care->appointments()->where('appointments.id', $id)->firstOrFail();
        abort_if($row->status === 'cancelled' || Carbon::parse($row->starts_at)->isPast(), 409);
        if ($action === 'confirm') {
            abort_unless($row->status === 'pending', 409);
            $care->change('appointments', $id, ['status' => 'confirmed']);
        } else {
            $changes = $action === 'cancel' ? ['status' => 'cancelled']
                : ['status' => 'pending', 'schedule_id' => $this->reserve($request, $care, $row->patient_id)];
            $care->change('appointments', $id, $changes);
            $care->owned('schedules')->where('id', $row->schedule_id)->update(['available' => true, 'updated_at' => now(), 'version' => DB::raw('version + 1')]);
        }

        return $care->respond($care->appointments(), $id);
    }

    private function reserve(Request $request, ProviderCare $care, string $patient): string
    {
        $id = $request->validate(['scheduleId' => 'required|uuid'])['scheduleId'];
        Patient::query()->whereKey($patient)->lockForUpdate()->firstOrFail();
        $slot = $care->owned('schedules')->where('id', $id)->lockForUpdate()->firstOrFail();
        abort_if(! $slot->available || Carbon::parse($slot->starts_at)->isPast(), 409);
        abort_if(DB::table('appointments')->join('schedules', 'appointments.schedule_id', '=', 'schedules.id')
            ->where('patient_id', $patient)->where('starts_at', $slot->starts_at)->where('status', '!=', 'cancelled')->exists(), 409);
        $care->owned('schedules')->where('id', $id)->update(['available' => false, 'updated_at' => now(), 'version' => DB::raw('version + 1')]);

        return $id;
    }
}
