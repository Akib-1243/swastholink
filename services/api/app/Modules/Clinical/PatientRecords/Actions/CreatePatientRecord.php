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

        $entry = ['patient_id' => $patientId, 'workspace_id' => $workspaceId, 'record_kind' => $kind, 'authored_by' => $author->id, 'event_at' => $eventAt];
        abort_if(PatientRecord::query()->where($entry)->where('status', '!=', ClinicalRecordStatus::EnteredInError)->exists(),
            409, 'You already recorded this kind of entry for this moment.');

        return PatientRecord::query()->create([...$entry, 'source_kind' => 'clinician', 'recorded_at' => now()]);
    }
}
