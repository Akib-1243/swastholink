<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EmergencyManagement\Actions;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareOperations\EmergencyManagement\Models\EmergencyVisit;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;

/**
 * Records a patient arriving at the emergency department. Triage follows as its own step.
 *
 * Call inside the request's transaction.
 */
final class CreateEmergencyVisit
{
    public function __construct(
        private HospitalWriteGuard $guard,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: EmergencyVisit, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $workspaceId = $this->guard->encounter($actor, $input['encounterId'], ClinicalRecordKind::Encounter)['workspaceId'];
        $this->guard->department($input['departmentId'], $workspaceId);
        abort_if(EmergencyVisit::query()->where('encounter_id', $input['encounterId'])->exists(), 409, 'This encounter already has an emergency visit.');

        $record = EmergencyVisit::query()->create([
            'encounter_id' => $input['encounterId'],
            'department_id' => $input['departmentId'],
            'arrival_mode' => $input['arrivalMode'],
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
