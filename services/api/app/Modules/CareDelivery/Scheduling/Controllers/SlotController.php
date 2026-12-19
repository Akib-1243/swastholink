<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Controllers;

use App\Modules\CareDelivery\Scheduling\Models\ScheduleSlot;
use App\Modules\CareDelivery\Scheduling\Resources\ScheduleSlotResource;
use App\Modules\CareDelivery\Scheduling\Services\SlotBookingService;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * The patient side of booking: see a professional's open times, and take one.
 *
 * Listing is public because a patient chooses a doctor before signing in. Booking
 * and cancelling need an account, and the service resolves the patient from the
 * signed-in user rather than from the request body, so nobody can book on behalf
 * of another person.
 */
final class SlotController
{
    public function __construct(
        private SlotBookingService $booking,
        private VerifiedProfessionalQuery $professionals,
    ) {}

    /** The open times of one published professional on one day, in that plan's timezone. */
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'professionalId' => ['required', 'uuid'],
            'date' => ['sometimes', 'date_format:Y-m-d'],
            'visitMode' => ['sometimes', 'in:in_person,video,home'],
        ]);

        // Only a professional the directory already shows may be booked.
        $this->professionals->published()->whereKey($data['professionalId'])->firstOrFail();

        $day = isset($data['date'])
            ? Carbon::parse($data['date'], 'Asia/Dhaka')->startOfDay()->utc()
            : now('Asia/Dhaka')->startOfDay()->utc();

        $slots = ScheduleSlot::query()
            ->join('schedules', 'schedules.id', '=', 'schedule_slots.schedule_id')
            ->where('schedule_slots.professional_id', $data['professionalId'])
            ->where('schedules.plan_status', 'active')
            ->where('schedule_slots.status', 'open')
            ->where('schedule_slots.starts_at', '>=', max($day, now()))
            ->where('schedule_slots.starts_at', '<', $day->copy()->addDay())
            ->when($data['visitMode'] ?? null, fn ($query, $mode) => $query->where('schedules.visit_mode', $mode))
            ->orderBy('schedule_slots.starts_at')
            ->select('schedule_slots.*', 'schedules.visit_mode', 'schedules.fee_minor', 'schedules.currency', 'schedules.facility_id')
            ->paginate(Page::size($request));

        return Page::response($request, $slots, ScheduleSlotResource::class);
    }

    /** Books one time for the signed-in patient. */
    public function book(Request $request, string $slotId): JsonResponse
    {
        $data = $request->validate([
            'reason' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'visitType' => ['sometimes', 'in:first,follow_up,report_review'],
        ]);

        $id = $this->booking->book($request, $slotId, $data['reason'] ?? null, $data['visitType'] ?? 'first');

        return response()->json(['id' => $id], 201);
    }

    /** Cancels the signed-in patient's own appointment and frees the place. */
    public function cancel(Request $request, string $appointmentId): JsonResponse
    {
        $data = $request->validate(['reasonCode' => ['sometimes', 'nullable', 'string', 'max:64']]);
        $this->booking->cancel($request, $appointmentId, $data['reasonCode'] ?? null);

        return response()->json(['id' => $appointmentId, 'status' => 'cancelled']);
    }

    /** The signed-in patient's own appointments, soonest first. */
    public function mine(Request $request): JsonResponse
    {
        $data = $request->validate(['status' => ['sometimes', 'in:requested,confirmed,checked_in,completed,cancelled,no_show']]);

        $appointments = DB::table('appointments')
            ->join('patients', 'patients.id', '=', 'appointments.patient_id')
            ->join('professionals', 'professionals.id', '=', 'appointments.professional_id')
            ->where('patients.user_id', $request->user()->getKey())
            ->when($data['status'] ?? null, fn ($query, $status) => $query->where('appointments.status', $status))
            ->orderByRaw('coalesce(appointments.starts_at, appointments.created_at) desc')
            ->select(
                'appointments.id', 'appointments.status', 'appointments.starts_at', 'appointments.ends_at',
                'appointments.visit_mode', 'appointments.visit_type', 'appointments.serial_number',
                'appointments.fee_minor', 'appointments.currency', 'appointments.cancel_reason_code',
                'appointments.cancelled_at',
                'professionals.public_name as professional_name', 'professionals.slug as professional_slug',
            )
            ->paginate(Page::size($request));

        return response()->json([
            'data' => collect($appointments->items())->map(fn ($row): array => [
                'id' => $row->id,
                'status' => $row->status,
                'startsAt' => $row->starts_at === null ? null : Carbon::parse($row->starts_at)->utc()->toIso8601ZuluString(),
                'endsAt' => $row->ends_at === null ? null : Carbon::parse($row->ends_at)->utc()->toIso8601ZuluString(),
                'visitMode' => $row->visit_mode,
                'visitType' => $row->visit_type,
                'serialNumber' => $row->serial_number,
                'feeMinor' => $row->fee_minor,
                'currency' => $row->currency,
                'cancelReasonCode' => $row->cancel_reason_code,
                'cancelledAt' => $row->cancelled_at === null ? null : Carbon::parse($row->cancelled_at)->utc()->toIso8601ZuluString(),
                'professionalName' => $row->professional_name,
                'professionalSlug' => $row->professional_slug,
            ])->all(),
            'meta' => ['page' => $appointments->currentPage(), 'perPage' => $appointments->perPage(), 'total' => $appointments->total()],
        ]);
    }
}
