<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Controllers;

use App\Modules\CareDelivery\Scheduling\Models\ScheduleSlot;
use App\Modules\CareDelivery\Scheduling\Resources\ScheduleSlotResource;
use App\Modules\CareDelivery\Scheduling\Services\SlotBookingService;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Shared\Http\Page;
use Illuminate\Database\Query\Builder;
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
            // The "share my health record" box on the booking form; unticked unless the patient ticks it.
            'shareRecord' => ['sometimes', 'boolean'],
        ]);

        $booking = $this->booking->book($request, $slotId, $data['reason'] ?? null, $data['visitType'] ?? 'first', $request->boolean('shareRecord'));

        // The plan decides the outcome: automatic plans confirm, approval plans leave it requested.
        // `recordSharing` says what actually happened to the optional record share, so the page never
        // claims more access than the clinic has.
        return response()->json([
            'id' => $booking['id'],
            'status' => (string) DB::table('appointments')->where('id', $booking['id'])->value('status'),
            'recordSharing' => $booking['recordSharing'],
        ], 201);
    }

    /** Cancels the signed-in patient's own appointment and frees the place. */
    public function cancel(Request $request, string $appointmentId): JsonResponse
    {
        $data = $request->validate(['reasonCode' => ['sometimes', 'nullable', 'string', 'max:64']]);
        $this->booking->cancel($request, $appointmentId, $data['reasonCode'] ?? null);

        return response()->json(['id' => $appointmentId, 'status' => 'cancelled']);
    }

    /** The signed-in patient's own appointments, latest first. */
    public function mine(Request $request): JsonResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', 'in:pending,requested,confirmed,checked_in,completed,cancelled,no_show,declined'],
            // upcoming: not yet started and still open; past: started, or closed.
            'when' => ['sometimes', 'in:upcoming,past'],
        ]);
        $at = 'coalesce(appointments.starts_at, appointments.created_at)';

        $appointments = $this->own($request)
            ->when($data['status'] ?? null, fn ($query, $status) => $query->where('appointments.status', $status))
            ->when(($data['when'] ?? null) === 'upcoming', fn ($query) => $query->whereRaw("$at >= ?", [now()])
                ->whereIn('appointments.status', ['pending', 'requested', 'confirmed', 'checked_in']))
            ->when(($data['when'] ?? null) === 'past', fn ($query) => $query->where(fn ($q) => $q->whereRaw("$at < ?", [now()])
                ->orWhereIn('appointments.status', ['completed', 'cancelled', 'no_show', 'declined'])))
            ->orderByRaw("$at ".(($data['when'] ?? null) === 'upcoming' ? 'asc' : 'desc'))
            ->paginate(Page::size($request));

        return response()->json([
            'data' => collect($appointments->items())->map($this->present(...))->all(),
            'meta' => ['page' => $appointments->currentPage(), 'perPage' => $appointments->perPage(), 'total' => $appointments->total()],
        ]);
    }

    /** One of the signed-in patient's own appointments. Another patient's is not found. */
    public function show(Request $request, string $appointmentId): JsonResponse
    {
        return response()->json($this->present($this->own($request)->where('appointments.id', $appointmentId)->firstOrFail()));
    }

    /** Changes the reason or visit type of the patient's own open appointment. */
    public function update(Request $request, string $appointmentId): JsonResponse
    {
        $data = $request->validate([
            'version' => ['required', 'integer', 'min:1'],
            'reason' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'visitType' => ['sometimes', 'in:first,follow_up,report_review'],
        ]);
        $this->booking->update($request, $appointmentId, (int) $data['version'], array_intersect_key($data, array_flip(['reason', 'visitType'])));

        return $this->show($request, $appointmentId);
    }

    /** Moves the patient's own open appointment to another time of the same professional. */
    public function reschedule(Request $request, string $appointmentId): JsonResponse
    {
        $data = $request->validate([
            'version' => ['required', 'integer', 'min:1'],
            'slotId' => ['required', 'uuid'],
        ]);
        $id = $this->booking->reschedule($request, $appointmentId, (int) $data['version'], $data['slotId']);

        return $this->show($request, $id)->setStatusCode(201);
    }

    /** The signed-in user's own appointments, joined to what the patient may see about them. */
    private function own(Request $request): Builder
    {
        return DB::table('appointments')
            ->join('patients', 'patients.id', '=', 'appointments.patient_id')
            ->join('professionals', 'professionals.id', '=', 'appointments.professional_id')
            ->where('patients.user_id', $request->user()->getKey())
            ->select(
                'appointments.id', 'appointments.version', 'appointments.status', 'appointments.starts_at', 'appointments.ends_at',
                'appointments.visit_mode', 'appointments.visit_type', 'appointments.serial_number', 'appointments.reason',
                'appointments.fee_minor', 'appointments.currency', 'appointments.cancel_reason_code',
                'appointments.cancelled_at', 'appointments.rescheduled_from_id', 'appointments.workspace_id',
                'professionals.id as professional_id', 'professionals.public_name as professional_name', 'professionals.slug as professional_slug',
            );
    }

    /** @return array<string, mixed> */
    private function present(object $row): array
    {
        $time = fn (?string $value): ?string => $value === null ? null : Carbon::parse($value)->utc()->toIso8601ZuluString();

        return [
            'id' => $row->id,
            'version' => (int) $row->version,
            'status' => $row->status,
            'startsAt' => $time($row->starts_at),
            'endsAt' => $time($row->ends_at),
            'visitMode' => $row->visit_mode,
            'visitType' => $row->visit_type,
            'serialNumber' => $row->serial_number,
            'reason' => $row->reason,
            'feeMinor' => $row->fee_minor,
            'currency' => $row->currency,
            'cancelReasonCode' => $row->cancel_reason_code,
            'cancelledAt' => $time($row->cancelled_at),
            'rescheduledFromId' => $row->rescheduled_from_id,
            'professionalId' => $row->professional_id,
            'professionalName' => $row->professional_name,
            'professionalSlug' => $row->professional_slug,
        ];
    }
}
