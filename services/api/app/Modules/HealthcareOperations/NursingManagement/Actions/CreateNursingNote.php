<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\NursingManagement\Actions;

use App\Modules\Clinical\PatientRecords\Actions\CreatePatientRecord;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareOperations\NursingManagement\Models\NursingNote;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;

/**
 * Writes a nursing note for a stay, signed by the actor's professional profile.
 *
 * Call inside the request's transaction.
 */
final class CreateNursingNote
{
    public function __construct(
        private HospitalWriteGuard $guard,
        private CreatePatientRecord $records,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: NursingNote, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $stay = $this->guard->stay($actor, $input['stayId']);
        $nurseId = $this->guard->professionalId($actor);
        // The record checks the patient's consent for the stay's workspace.
        $record = $this->records->handle($actor, $stay->patient_id, $stay->workspace_id, ClinicalRecordKind::ClinicalNote, now());
        $record->forceFill(['has_content' => true])->save();
        $workspaceId = $stay->workspace_id;

        $record = NursingNote::query()->create([
            'record_id' => $record->id,
            'stay_id' => $stay->id,
            'nurse_id' => $nurseId,
            'shift' => $input['shift'],
            'body' => $input['body'],
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
