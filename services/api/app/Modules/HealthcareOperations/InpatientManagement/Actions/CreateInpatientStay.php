<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InpatientManagement\Actions;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareOperations\InpatientManagement\Models\InpatientStay;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;
use App\Shared\Records\ServerValues;
use Illuminate\Support\Carbon;

/**
 * Admits a patient to a facility of the workspace. A patient has one open stay in a workspace.
 *
 * Call inside the request's transaction.
 */
final class CreateInpatientStay
{
    public function __construct(
        private HospitalWriteGuard $guard,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: InpatientStay, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $workspaceId = $this->guard->patient($actor, $input['patientId'], $input['workspaceId'], ClinicalRecordKind::Encounter);
        abort_unless($this->guard->facility($actor, $input['facilityId']) === $workspaceId, 422, 'The facility is not part of this workspace.');
        if (isset($input['encounterId'])) {
            abort_unless($this->guard->encounter($actor, $input['encounterId'], ClinicalRecordKind::Encounter) === ['patientId' => $input['patientId'], 'workspaceId' => $workspaceId], 422, 'The encounter is not this patient\'s encounter here.');
        }
        abort_if(InpatientStay::query()->where('patient_id', $input['patientId'])->where('workspace_id', $workspaceId)->where('status', 'admitted')->exists(), 409, 'The patient is already admitted here.');

        $record = InpatientStay::query()->create([
            'patient_id' => $input['patientId'],
            'workspace_id' => $workspaceId,
            'facility_id' => $input['facilityId'],
            'admission_number' => ServerValues::number('ADM'),
            'encounter_id' => $input['encounterId'] ?? null,
            'attending_professional_id' => $input['attendingProfessionalId'] ?? null,
            'admitted_at' => isset($input['admittedAt']) ? Carbon::parse($input['admittedAt'])->utc() : now(),
            'expected_discharge_on' => $input['expectedDischargeOn'] ?? null,
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
