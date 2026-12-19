<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\DischargeManagement\Actions;

use App\Modules\Clinical\PatientRecords\Actions\CreatePatientRecord;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareOperations\DischargeManagement\Models\DischargeSummary;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;

/**
 * Drafts the discharge summary of a stay. It is a clinical note of the patient and needs the patient's consent.
 *
 * Call inside the request's transaction.
 */
final class CreateDischargeSummary
{
    public function __construct(
        private HospitalWriteGuard $guard,
        private CreatePatientRecord $records,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: DischargeSummary, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $stay = $this->guard->stay($actor, $input['stayId']);
        abort_if(DischargeSummary::query()->where('stay_id', $stay->id)->exists(), 409, 'This stay already has a discharge summary.');
        // The record checks the patient's consent for the stay's workspace.
        $record = $this->records->handle($actor, $stay->patient_id, $stay->workspace_id, ClinicalRecordKind::ClinicalNote, now());
        $record->forceFill(['has_content' => true])->save();
        $workspaceId = $stay->workspace_id;

        $record = DischargeSummary::query()->create([
            'record_id' => $record->id,
            'stay_id' => $stay->id,
            'summary' => $input['summary'],
            'follow_up_text' => $input['followUpText'] ?? null,
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
