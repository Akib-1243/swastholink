<?php

declare(strict_types=1);

namespace App\Shared\Clinical;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareOperations\InpatientManagement\Models\InpatientStay;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Support\Facades\DB;

/**
 * The checks every new hospital record passes before it is saved.
 *
 * The workspace a record is added to is always worked out from what it points
 * at, never taken from the caller alone, and the actor must work there. When
 * the record is about a patient, the patient must have allowed that workspace
 * to write such records.
 */
final class HospitalWriteGuard
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private ConsentEvaluationService $consents,
        private FacilityScope $facilities,
    ) {}

    /** The actor works in this workspace. */
    public function actsIn(User $actor, ?string $workspaceId): string
    {
        abort_unless(is_string($workspaceId) && $this->access->actsIn($actor, $workspaceId), 403, 'You do not work in this workspace.');

        return $workspaceId;
    }

    /** The actor works in the workspace and the patient allows it to write this kind of record. */
    public function patient(User $actor, string $patientId, ?string $workspaceId, ClinicalRecordKind $kind): string
    {
        $workspaceId = $this->actsIn($actor, $workspaceId);
        // The same answer for an unknown patient, so an id cannot be tested here.
        abort_unless($this->consents->mayWrite($actor, $patientId, $workspaceId, $kind), 403, 'The patient has not allowed this.');

        return $workspaceId;
    }

    /** The workspace of a facility the actor works in. */
    public function facility(User $actor, string $facilityId): string
    {
        return $this->actsIn($actor, $this->facilities->workspaceIdOf($facilityId));
    }

    /** The workspace of a ward the actor works in. */
    public function ward(User $actor, string $wardId): string
    {
        $facilityId = DB::table('wards')->where('id', $wardId)->value('facility_id');
        abort_unless(is_string($facilityId), 422, 'The ward is not known.');

        return $this->facility($actor, $facilityId);
    }

    /** An open stay in a workspace the actor works in, locked for the change. */
    public function stay(User $actor, string $stayId): InpatientStay
    {
        $stay = InpatientStay::query()->whereKey($stayId)->lockForUpdate()->first();
        abort_if($stay === null, 422, 'The stay is not known.');
        $this->actsIn($actor, $stay->workspace_id);

        return $stay;
    }

    /**
     * The patient and workspace of an encounter the actor works in.
     *
     * @return array{patientId: string, workspaceId: string}
     */
    public function encounter(User $actor, string $encounterId, ClinicalRecordKind $kind): array
    {
        $record = DB::table('encounters')->join('patient_records', 'patient_records.id', '=', 'encounters.record_id')
            ->where('encounters.id', $encounterId)->first(['patient_records.patient_id', 'patient_records.workspace_id']);
        abort_if($record === null, 422, 'The encounter is not known.');
        $workspaceId = $this->patient($actor, (string) $record->patient_id, (string) $record->workspace_id, $kind);

        return ['patientId' => (string) $record->patient_id, 'workspaceId' => $workspaceId];
    }

    /** The professional profile of the actor, who must have one to sign clinical notes. */
    public function professionalId(User $actor): string
    {
        $professionalId = DB::table('professionals')->where('user_id', $actor->id)->value('id');
        abort_unless(is_string($professionalId), 403, 'Only a professional may write this.');

        return $professionalId;
    }

    /** A department, when one is named, belongs to the organization of the workspace. */
    public function department(?string $departmentId, string $workspaceId): void
    {
        if ($departmentId === null) {
            return;
        }
        abort_unless(DB::table('departments')->join('workspaces', 'workspaces.organization_id', '=', 'departments.organization_id')
            ->where('departments.id', $departmentId)->where('workspaces.id', $workspaceId)->exists(), 422, 'The department is not part of this workspace.');
    }
}
