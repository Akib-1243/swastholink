<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\AdmissionManagement\Actions;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareOperations\AdmissionManagement\Models\AdmissionRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;

/**
 * Asks for a patient to be admitted. The person who asks is recorded and may not decide it later.
 *
 * Call inside the request's transaction.
 */
final class CreateAdmissionRequest
{
    public function __construct(
        private HospitalWriteGuard $guard,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: AdmissionRequest, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $workspaceId = $this->guard->patient($actor, $input['patientId'], $input['workspaceId'], ClinicalRecordKind::Encounter);

        $record = AdmissionRequest::query()->create([
            'patient_id' => $input['patientId'],
            'workspace_id' => $workspaceId,
            'requested_by' => $actor->id,
            'ward_type' => $input['wardType'],
            'priority' => $input['priority'] ?? 'planned',
            'reason' => $input['reason'] ?? null,
            'wanted_on' => $input['wantedOn'] ?? null,
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
