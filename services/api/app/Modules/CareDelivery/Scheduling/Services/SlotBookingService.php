<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Services;

use App\Modules\CareDelivery\Scheduling\Enums\BookingMode;
use App\Modules\CareDelivery\Scheduling\Enums\SlotStatus;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareNetwork\PatientConnections\Enums\ConnectionStatus;
use App\Modules\HealthcareNetwork\PatientConnections\Models\Connection;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\ConsentManagement\Actions\GrantConsent;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentAction;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentPurpose;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\ConsentManagement\Requests\GrantConsentRequest;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Services\NotificationService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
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
        private GrantConsent $grant,
    ) {}

    /**
     * Takes one place in a slot for the signed-in user.
     *
     * @return string the new appointment's id
     */
    public function book(Request $request, string $slotId, ?string $reason, string $visitType, bool $shareRecord = false): string
    {
        return DB::transaction(function () use ($request, $slotId, $reason, $visitType, $shareRecord): string {
            $patient = Patient::query()->where('user_id', $request->user()->getKey())
                ->where('status', 'active')->lockForUpdate()->firstOrFail();

            [$slot, $plan] = $this->claim($slotId);
            $id = $this->place($request, $slot, $plan, [
                'patient_id' => $patient->id,
                'visit_type' => $visitType,
                'reason' => $reason,
            ]);

            $this->connect($request, $patient, $slot->workspace_id);
            if ($shareRecord) {
                $this->shareRecord($request, $patient, $slot->workspace_id, CarbonImmutable::parse($slot->starts_at));
            }
            // The patient made this booking, so the person to tell is the professional.
            $professionalUserId = DB::table('professionals')->where('id', $slot->professional_id)->value('user_id');
            if ($professionalUserId !== null) {
                $this->notifications->toUser((string) $professionalUserId, NotificationTemplate::AppointmentBooked, 'appointment', $id);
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
            $this->tellProfessional($appointment->professional_id, NotificationTemplate::AppointmentPatientCancelled, $appointmentId);

            return $appointmentId;
        });
    }

    /**
     * Changes what the patient may change on their own appointment: the reason and the visit type.
     * The time is changed by rescheduling, never here (owner decision, 19 December 2026).
     *
     * @param  array{reason?: ?string, visitType?: string}  $changes
     */
    public function update(Request $request, string $appointmentId, int $version, array $changes): void
    {
        DB::transaction(function () use ($request, $appointmentId, $version, $changes): void {
            $appointment = $this->ownOpen($request, $appointmentId);

            $fields = [];
            if (array_key_exists('reason', $changes)) {
                $fields['reason'] = $changes['reason'];
            }
            if (array_key_exists('visitType', $changes)) {
                $fields['visit_type'] = $changes['visitType'];
            }

            abort_unless(DB::table('appointments')->where('id', $appointment->id)->where('version', $version)
                ->update([...$fields, 'updated_at' => now(), 'version' => $version + 1]) === 1, 409, 'This appointment was changed by someone else. Reload it and try again.');
            $this->audit->record($request, 'clinical.care.write', 'care_operation', $appointment->id, workspaceId: $appointment->workspace_id);
        });
    }

    /**
     * Moves the patient's own appointment to another open time of the same professional
     * in the same workspace, any time before it starts.
     *
     * @return string the new appointment's id
     */
    public function reschedule(Request $request, string $appointmentId, int $version, string $slotId): string
    {
        return DB::transaction(function () use ($request, $appointmentId, $version, $slotId): string {
            $appointment = $this->ownOpen($request, $appointmentId);
            abort_unless((int) $appointment->version === $version, 409, 'This appointment was changed by someone else. Reload it and try again.');

            $id = $this->moveToSlot($request, $appointment, $slotId, null);
            $this->tellProfessional($appointment->professional_id, NotificationTemplate::AppointmentPatientRescheduled, $id);

            return $id;
        });
    }

    /**
     * Moves an open appointment onto another slot of the same professional in the same workspace.
     *
     * The old row is kept as cancelled with the reason code `rescheduled`, and the new
     * row points back at it through `rescheduled_from_id`, so the history of the visit
     * is never lost. Call it inside a transaction with the old row already locked.
     *
     * @param  ?string  $status  the new row's status; null takes it from the new slot's plan
     * @return string the new appointment's id
     */
    public function moveToSlot(Request $request, object $old, string $slotId, ?string $status): string
    {
        abort_if($old->slot_id === $slotId, 409, 'Choose a different time.');
        [$slot, $plan] = $this->claim($slotId);
        abort_unless($slot->professional_id === $old->professional_id && $slot->workspace_id === $old->workspace_id, 422, 'Choose a time with the same professional.');

        DB::table('appointments')->where('id', $old->id)->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by' => $request->user()->getKey(),
            'cancel_reason_code' => 'rescheduled',
            'updated_at' => now(),
            'version' => DB::raw('version + 1'),
        ]);
        if ($old->slot_id !== null) {
            $this->releasePlace($old->slot_id);
        }

        $id = $this->place($request, $slot, $plan, [
            'patient_id' => $old->patient_id,
            'visit_type' => $old->visit_type,
            'reason' => $old->reason,
            'rescheduled_from_id' => $old->id,
        ], $status);
        $this->audit->record($request, 'clinical.care.write', 'care_operation', $old->id, workspaceId: $old->workspace_id);

        return $id;
    }

    /** The signed-in patient's own appointment, locked, still open and not yet started. */
    private function ownOpen(Request $request, string $appointmentId): object
    {
        $patient = Patient::query()->where('user_id', $request->user()->getKey())->where('status', 'active')->firstOrFail();
        $appointment = DB::table('appointments')->where('id', $appointmentId)
            ->where('patient_id', $patient->id)->lockForUpdate()->firstOrFail();

        abort_unless(in_array($appointment->status, ['pending', 'requested', 'confirmed'], true), 409, 'This appointment can no longer be changed.');
        $startsAt = $appointment->starts_at
            ?? DB::table('schedules')->where('id', $appointment->schedule_id)->value('starts_at');
        abort_if($startsAt !== null && Carbon::parse($startsAt)->isPast(), 409, 'This appointment has already started.');

        return $appointment;
    }

    /**
     * Locks a slot and checks it can still take one more patient.
     *
     * @return array{0: object, 1: object} the slot and its plan
     */
    private function claim(string $slotId): array
    {
        // The slot row is the lock that serialises competing bookings.
        $slot = DB::table('schedule_slots')->where('id', $slotId)->lockForUpdate()->firstOrFail();
        $plan = DB::table('schedules')->where('id', $slot->schedule_id)->firstOrFail();

        // The directory may have withdrawn the professional since the times were listed.
        abort_unless($this->professionals->published()->whereKey($slot->professional_id)->exists(), 404);
        abort_unless($plan->plan_status === 'active', 409, 'This schedule is no longer open for booking.');
        abort_unless(SlotStatus::from($slot->status)->isBookable(), 409, 'This time is no longer available.');
        abort_if(DB::table('schedule_slots')->where('id', $slotId)->where('starts_at', '<=', now())->exists(), 409, 'This time has already passed.');
        abort_if($slot->booked_count >= $slot->capacity, 409, 'This time is fully booked.');

        return [$slot, $plan];
    }

    /**
     * Writes the appointment on a claimed slot and takes one place in it.
     *
     * @param  array<string, mixed>  $fields  patient_id, visit_type, reason and optionally rescheduled_from_id
     * @param  ?string  $status  null takes it from the plan: automatic plans confirm, approval plans request
     */
    private function place(Request $request, object $slot, object $plan, array $fields, ?string $status = null): string
    {
        $id = (string) Str::uuid();
        $automatic = BookingMode::from($plan->booking_mode) === BookingMode::Automatic;

        DB::table('appointments')->insert([
            ...$fields,
            'id' => $id,
            'workspace_id' => $slot->workspace_id,
            'professional_id' => $slot->professional_id,
            'schedule_id' => $slot->schedule_id,
            'slot_id' => $slot->id,
            'facility_id' => $plan->facility_id,
            'booked_by' => $request->user()->getKey(),
            'status' => $status ?? ($automatic ? 'confirmed' : 'requested'),
            'visit_mode' => $plan->visit_mode,
            'starts_at' => $slot->starts_at,
            'ends_at' => $slot->ends_at,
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

        return $id;
    }

    private function tellProfessional(string $professionalId, NotificationTemplate $template, string $appointmentId): void
    {
        $userId = DB::table('professionals')->where('id', $professionalId)->value('user_id');
        if ($userId !== null) {
            $this->notifications->toUser((string) $userId, $template, 'appointment', $appointmentId);
        }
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
        ]);
        $this->audit->record($request, 'connection.request', 'patient_connection', $connection->id, workspaceId: $workspaceId);
        $connection->changeStatus(ConnectionStatus::Accepted);
        $this->audit->record($request, 'connection.accept', 'patient_connection', $connection->id, workspaceId: $workspaceId);
    }

    /** How long a record share made at booking lasts after the visit; the patient can revoke it any time. */
    public const SHARE_DAYS_AFTER_VISIT = 90;

    /**
     * Grants the booked workspace read access to the patient's health record.
     *
     * Only when the patient ticked the box. It goes through the same GrantConsent
     * action and validation as the consent page, so it is an ordinary consent the
     * patient sees and can revoke: purpose treatment, read only, every record kind,
     * lasting until 90 days after the visit. A live treatment consent for this
     * workspace already covers it, so that one is kept rather than duplicated.
     */
    private function shareRecord(Request $request, Patient $patient, string $workspaceId, CarbonImmutable $visit): void
    {
        $live = Consent::query()->unexpired()->where('patient_id', $patient->id)
            ->where('recipient_workspace_id', $workspaceId)->where('purpose', ConsentPurpose::Treatment->value)->exists();
        if ($live) {
            return;
        }

        $until = min($visit->addDays(self::SHARE_DAYS_AFTER_VISIT), CarbonImmutable::now()->addYear());
        $consentRequest = GrantConsentRequest::createFrom($request);
        $consentRequest->replace([
            'patientId' => $patient->id,
            'recipientWorkspaceId' => $workspaceId,
            'purpose' => ConsentPurpose::Treatment->value,
            'validUntil' => $until->utc()->toIso8601ZuluString(),
            'scopes' => array_map(fn (ClinicalRecordKind $kind): array => ['recordKind' => $kind->value, 'action' => ConsentAction::Read->value], ClinicalRecordKind::cases()),
            // Ticking the box at booking is the patient's confirmation.
            'confirmed' => true,
        ]);
        $consentRequest->setContainer(app())->setRedirector(app(Redirector::class));
        $consentRequest->validateResolved();

        $consent = $this->grant->handle($consentRequest);
        $this->audit->record($request, 'consent.grant', 'consent', $consent->id, workspaceId: $workspaceId);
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
