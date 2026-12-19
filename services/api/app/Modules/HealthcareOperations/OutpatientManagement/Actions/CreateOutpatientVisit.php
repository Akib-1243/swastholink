<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OutpatientManagement\Actions;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareOperations\OutpatientManagement\Models\OutpatientVisit;
use App\Modules\HealthcareOperations\QueueManagement\Models\QueueTicket;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;

/**
 * Opens an outpatient visit for an encounter, in a department of the same workspace.
 *
 * Call inside the request's transaction.
 */
final class CreateOutpatientVisit
{
    public function __construct(
        private HospitalWriteGuard $guard,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: OutpatientVisit, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $encounter = $this->guard->encounter($actor, $input['encounterId'], ClinicalRecordKind::Encounter);
        $workspaceId = $encounter['workspaceId'];
        $this->guard->department($input['departmentId'], $workspaceId);
        if (isset($input['queueTicketId'])) {
            abort_unless(QueueTicket::query()->whereKey($input['queueTicketId'])->where('workspace_id', $workspaceId)
                ->where('patient_id', $encounter['patientId'])->exists(), 422, 'The ticket is not this patient\'s ticket here.');
        }
        abort_if(OutpatientVisit::query()->where('encounter_id', $input['encounterId'])->exists(), 409, 'This encounter already has an outpatient visit.');

        $record = OutpatientVisit::query()->create([
            'encounter_id' => $input['encounterId'],
            'department_id' => $input['departmentId'],
            'queue_ticket_id' => $input['queueTicketId'] ?? null,
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
