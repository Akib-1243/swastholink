<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Services;

use App\Modules\CareDelivery\Scheduling\Enums\BookingMode;
use App\Modules\CareDelivery\Scheduling\Enums\SlotStatus;
use App\Modules\HealthcareNetwork\PatientConnections\Enums\ConnectionStatus;
use App\Modules\HealthcareNetwork\PatientConnections\Models\Connection;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Books a generated slot for the signed-in patient, and cancels their own booking.
 *
 * A slot is claimed by locking its row and checking the counter, so two patients
 * pressing the same time cannot both win. The unique index on
 * (patient_id, slot_id) for standing appointments is the backstop behind that.
 *
 * An appointment made here also fills `schedule_id`, because that column is
 * required and the older schedule-based queries join on it. Both paths therefore
 * see the same row.
 */
final class SlotBookingService
{
    public function __construct(
        private AuditService $audit,
        private NotificationService $notifications,
        private VerifiedProfessionalQuery $professionals,
    ) {}

    /**
     * Takes one place in a slot for the signed-in user.
     *
     * @return string the new appointment's id
     */
    public function book(Request $request, string $slotId, ?string $reason, string $visitType): string
    {
        return DB::transaction(function () use ($request, $slotId, $reason, $visitType): string {
            $patient = Patient::query()->where('user_id', $request->user()->getKey())
                ->where('status', 'active')->lockForUpdate()->firstOrFail();

            // The slot row is the lock that serialises competing bookings.
            $slot = DB::table('schedule_slots')->where('id', $slotId)->lockForUpdate()->firstOrFail();
            $plan = DB::table('schedules')->where('id', $slot->schedule_id)->firstOrFail();

            // The directory may have withdrawn the professional since the times were listed.
            abort_unless($this->professionals->published()->whereKey($slot->professional_id)->exists(), 404);
            abort_unless($plan->plan_status === 'active', 409, 'This schedule is no longer open for booking.');
            abort_unless(SlotStatus::from($slot->status)->isBookable(), 409, 'This time is no longer available.');
            abort_if(DB::table('schedule_slots')->where('id', $slotId)->where('starts_at', '<=', now())->exists(), 409, 'This time has already passed.');
            abort_if($slot->booked_count >= $slot->capacity, 409, 'This time is fully booked.');

            $id = (string) Str::uuid();
            $automatic = BookingMode::from($plan->booking_mode) === BookingMode::Automatic;

            DB::table('appointments')->insert([
                'id' => $id,
                'workspace_id' => $slot->workspace_id,
                'professional_id' => $slot->professional_id,
                'patient_id' => $patient->id,
                'schedule_id' => $slot->schedule_id,
                'slot_id' => $slot->id,
                'facility_id' => $plan->facility_id,
                'booked_by' => $request->user()->getKey(),
                'status' => $automatic ? 'confirmed' : 'requested',
                'visit_mode' => $plan->visit_mode,
                'visit_type' => $visitType,
                'starts_at' => $slot->starts_at,
                'ends_at' => $slot->ends_at,
                'reason' => $reason,
                // The chamber serial is the next free number inside this slot.
                'serial_number' => ((int) DB::table('appointments')->where('slot_id', $slot->id)->max('serial_number')) + 1,
                'fee_minor' => $plan->fee_minor,
                'currency' => $plan->fee_minor === null ? null : $plan->currency,
                'version' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('schedule_slots')->where('id', $slot->id)->update([
                'booked_count' => $slot->booked_count + 1,
                'updated_at' => now(),
                'version' => DB::raw('version + 1'),
            ]);

            $this->audit->record($request, 'clinical.care.write', 'care_operation', $id, workspaceId: $slot->workspace_id);
            $this->connect($request, $patient, $slot->workspace_id);
            // The patient made this booking, so the person to tell is the professional.
            $professionalUserId = DB::table('professionals')->where('id', $slot->professional_id)->value('user_id');
            if ($professionalUserId !== null) {
                $this->notifications->toUser((int) $professionalUserId, NotificationTemplate::AppointmentBooked, 'appointment', $id);
            }

            return $id;
        });
    }

    /**
     * Releases the patient's own appointment and gives the place back to the slot.
     *
     * @return string the cancelled appointment's id
     */
    public function cancel(Request $request, string $appointmentId, ?string $reasonCode): string
    {
        return DB::transaction(function () use ($request, $appointmentId, $reasonCode): string {
            $patient = Patient::query()->where('user_id', $request->user()->getKey())->firstOrFail();
            $appointment = DB::table('appointments')->where('id', $appointmentId)
                ->where('patient_id', $patient->id)->lockForUpdate()->firstOrFail();

            abort_if($appointment->status === 'cancelled', 409, 'This appointment is already cancelled.');
            abort_if(in_array($appointment->status, ['completed', 'no_show', 'checked_in'], true), 409, 'This appointment can no longer be cancelled.');
            $startsAt = $appointment->starts_at
                ?? DB::table('schedules')->where('id', $appointment->schedule_id)->value('starts_at');
            abort_if($startsAt !== null && Carbon::parse($startsAt)->isPast(), 409, 'This appointment has already started.');

            DB::table('appointments')->where('id', $appointmentId)->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_by' => $request->user()->getKey(),
                'cancel_reason_code' => $reasonCode,
                'updated_at' => now(),
                'version' => DB::raw('version + 1'),
            ]);

            if ($appointment->slot_id !== null) {
                $this->releasePlace($appointment->slot_id);
            }

            $this->audit->record($request, 'clinical.care.write', 'care_operation', $appointmentId, workspaceId: $appointment->workspace_id);

            return $appointmentId;
        });
    }

    /**
     * Makes sure the patient and the booked workspace are connected.
     *
     * The provider side only lists patients connected to the workspace, so without
     * this a first booking would never reach the doctor. Booking is the patient's
     * own choice of this provider, so it counts as their side of the connection:
     * an open request is accepted, and with none a connection is made already
     * accepted. A connection shares the patient's name with the provider and
     * nothing else; reading the health record still needs the patient's consent.
     */
    private function connect(Request $request, Patient $patient, string $workspaceId): void
    {
        $open = Connection::query()->where('patient_id', $patient->id)->where('workspace_id', $workspaceId)
            ->whereIn('status', [ConnectionStatus::Requested, ConnectionStatus::Accepted])->lockForUpdate()->first();

        if ($open?->status === ConnectionStatus::Accepted) {
            return;
        }

        if ($open !== null) {
            $open->changeStatus(ConnectionStatus::Accepted);
            $this->audit->record($request, 'connection.accept', 'patient_connection', $open->id, workspaceId: $workspaceId);

            return;
        }

        $connection = Connection::query()->create([
            'patient_id' => $patient->id,
            'workspace_id' => $workspaceId,
            'requested_by' => $request->user()->getKey(),
            'status' => ConnectionStatus::Accepted,
            'responded_at' => now(),
        ]);
        $this->audit->record($request, 'connection.request', 'patient_connection', $connection->id, workspaceId: $workspaceId);
        $this->audit->record($request, 'connection.accept', 'patient_connection', $connection->id, workspaceId: $workspaceId);
    }

    /**
     * Gives one place back to a slot when an appointment on it is cancelled or moved.
     *
     * The counter never drops below zero, even if rows were removed by hand.
     */
    public function releasePlace(string $slotId): void
    {
        DB::table('schedule_slots')->where('id', $slotId)->where('booked_count', '>', 0)->update([
            'booked_count' => DB::raw('booked_count - 1'),
            'updated_at' => now(),
            'version' => DB::raw('version + 1'),
        ]);
    }
}
