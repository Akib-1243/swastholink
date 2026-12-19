<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Actions;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareOperations\BloodServices\Models\BloodRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;
use Illuminate\Support\Carbon;

/**
 * Asks the blood bank for blood for a patient.
 *
 * Call inside the request's transaction.
 */
final class CreateBloodRequest
{
    public function __construct(
        private HospitalWriteGuard $guard,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: BloodRequest, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $workspaceId = $this->guard->patient($actor, $input['patientId'], $input['workspaceId'], ClinicalRecordKind::Procedure);
        if (isset($input['stayId'])) {
            $stay = $this->guard->stay($actor, $input['stayId']);
            abort_unless($stay->patient_id === $input['patientId'] && $stay->workspace_id === $workspaceId, 422, 'The stay is not this patient\'s stay here.');
        }
        if (isset($input['encounterId'])) {
            $encounter = $this->guard->encounter($actor, $input['encounterId'], ClinicalRecordKind::Procedure);
            abort_unless($encounter === ['patientId' => $input['patientId'], 'workspaceId' => $workspaceId], 422, 'The encounter is not this patient\'s encounter here.');
        }

        $record = BloodRequest::query()->create([
            'patient_id' => $input['patientId'],
            'workspace_id' => $workspaceId,
            'encounter_id' => $input['encounterId'] ?? null,
            'stay_id' => $input['stayId'] ?? null,
            'requested_by' => $actor->id,
            'component' => $input['component'],
            'blood_group' => $input['bloodGroup'],
            'rh' => $input['rh'],
            'units_needed' => $input['unitsNeeded'],
            'needed_at' => Carbon::parse($input['neededAt'])->utc(),
            'urgency' => $input['urgency'] ?? 'routine',
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
