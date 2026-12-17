<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Services;

use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Checks that a medical record named by a care record is of the same patient and workspace, and readable by the user. */
final class CareReferences
{
    public function __construct(private ConsentEvaluationService $consents) {}

    public function encounter(User $user, string $encounterId, string $patientId, string $workspaceId, string $field = 'encounterId'): Encounter
    {
        $encounter = Encounter::query()->with('record')->whereIn('record_id', $this->records($user, $patientId, $workspaceId, ClinicalRecordKind::Encounter))->find($encounterId);

        return $encounter ?? $this->refuse($field, 'This visit record is not of this patient and workspace.');
    }

    public function note(User $user, string $recordId, string $patientId, string $workspaceId): void
    {
        if ($this->records($user, $patientId, $workspaceId, ClinicalRecordKind::ClinicalNote)->whereKey($recordId)->doesntExist()) {
            $this->refuse('noteRecordId', 'This note is not of this patient and workspace.');
        }
    }

    /** A medical record of any kind. */
    public function record(User $user, string $recordId, string $patientId, string $workspaceId): void
    {
        if ($this->records($user, $patientId, $workspaceId)->whereKey($recordId)->doesntExist()) {
            $this->refuse('recordId', 'This record is not of this patient and workspace.');
        }
    }

    public function appointment(string $appointmentId, string $patientId, string $workspaceId): void
    {
        $fits = DB::table('appointments')->where('id', $appointmentId)->where('status', '!=', 'cancelled')
            ->where('patient_id', $patientId)->where('workspace_id', $workspaceId)->exists();
        if (! $fits) {
            $this->refuse('appointmentId', 'This appointment is not of this patient and workspace.');
        }
    }

    /**
     * @return Builder<PatientRecord>
     */
    private function records(User $user, string $patientId, string $workspaceId, ?ClinicalRecordKind $kind = null): Builder
    {
        return $this->consents->readable($user, $workspaceId)->where('patient_records.patient_id', $patientId)
            ->when($kind !== null, fn ($q) => $q->where('patient_records.record_kind', $kind))->where('patient_records.status', '!=', 'entered_in_error')->select('patient_records.id');
    }

    private function refuse(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => [$message]]);
    }
}
