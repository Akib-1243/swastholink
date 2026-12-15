<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Actions;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Support\Carbon;

/** Call inside a transaction. */
final class CreatePatientRecord
{
    public function __construct(private ConsentEvaluationService $consents) {}

    public function handle(User $author, string $patientId, string $workspaceId, ClinicalRecordKind $kind, Carbon $eventAt): PatientRecord
    {
        // Locking the patient makes a repeated request see the first one.
        Patient::query()->whereKey($patientId)->lockForUpdate()->first();
        // The same answer for an unknown patient, so an id cannot be tested here.
        abort_unless($this->consents->mayWrite($author, $patientId, $workspaceId, $kind), 403, 'The patient has not allowed this.');

        return PatientRecord::query()->create([
            'patient_id' => $patientId,
            'workspace_id' => $workspaceId,
            'record_kind' => $kind,
            'authored_by' => $author->id,
            'source_kind' => 'clinician',
            'event_at' => $eventAt,
            'recorded_at' => now(),
        ]);
    }

    /** For a record made before its content: one empty record for each kind and moment is enough. */
    public function handleEmpty(User $author, string $patientId, string $workspaceId, ClinicalRecordKind $kind, Carbon $eventAt): PatientRecord
    {
        $record = $this->handle($author, $patientId, $workspaceId, $kind, $eventAt);
        abort_if(PatientRecord::query()->where(['patient_id' => $patientId, 'workspace_id' => $workspaceId, 'record_kind' => $kind, 'authored_by' => $author->id, 'event_at' => $eventAt, 'has_content' => false])
            ->whereKeyNot($record->id)->where('status', '!=', ClinicalRecordStatus::EnteredInError)->exists(), 409, 'You already started this kind of record for this moment.');

        return $record;
    }

    /** A record sent by another system. It has no author here, and needs the same consent from the patient. */
    public function handleImported(string $patientId, string $workspaceId, ClinicalRecordKind $kind, Carbon $eventAt): PatientRecord
    {
        abort_unless($this->consents->workspaceMayWrite($patientId, $workspaceId, $kind), 403, 'The patient has not allowed this.');

        return PatientRecord::query()->create([
            'patient_id' => $patientId,
            'workspace_id' => $workspaceId,
            'record_kind' => $kind,
            'source_kind' => 'external_system',
            'event_at' => $eventAt,
            'recorded_at' => now(),
        ]);
    }
}
