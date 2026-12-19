<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Actions;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperatingRoom;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperationBooking;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;
use Illuminate\Support\Carbon;

/**
 * Books an operating room for a patient's procedure. Two open bookings of a room never overlap.
 *
 * Call inside the request's transaction.
 */
final class CreateOperationBooking
{
    public function __construct(
        private HospitalWriteGuard $guard,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: OperationBooking, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $room = OperatingRoom::query()->whereKey($input['roomId'])->lockForUpdate()->firstOrFail();
        abort_unless($room->status->value === 'active', 409, 'The operating room is not in use.');
        $workspaceId = $this->guard->patient($actor, $input['patientId'], $this->guard->facility($actor, $room->facility_id), ClinicalRecordKind::Procedure);
        if (isset($input['stayId'])) {
            $stay = $this->guard->stay($actor, $input['stayId']);
            abort_unless($stay->patient_id === $input['patientId'] && $stay->workspace_id === $workspaceId, 422, 'The stay is not this patient\'s stay here.');
        }
        if (isset($input['encounterId'])) {
            abort_unless($this->guard->encounter($actor, $input['encounterId'], ClinicalRecordKind::Procedure) === ['patientId' => $input['patientId'], 'workspaceId' => $workspaceId], 422, 'The encounter is not this patient\'s encounter here.');
        }
        $startsAt = Carbon::parse($input['startsAt'])->utc();
        $endsAt = Carbon::parse($input['endsAt'])->utc();
        // The room is locked above, so two bookings cannot take the same time.
        abort_if(OperationBooking::query()->where('room_id', $room->id)->whereNotIn('status', ['cancelled', 'completed'])
            ->where('starts_at', '<', $endsAt)->where('ends_at', '>', $startsAt)->exists(), 409, 'The room is already booked at this time.');

        $record = OperationBooking::query()->create([
            'room_id' => $room->id,
            'patient_id' => $input['patientId'],
            'stay_id' => $input['stayId'] ?? null,
            'encounter_id' => $input['encounterId'] ?? null,
            'lead_professional_id' => $input['leadProfessionalId'],
            'procedure_display' => $input['procedureDisplay'],
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'consent_document_id' => $input['consentDocumentId'] ?? null,
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
