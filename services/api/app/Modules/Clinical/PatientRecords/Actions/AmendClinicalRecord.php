<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Actions;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Support\Carbon;

/**
 * Corrects a record and keeps what it said before. Only the workspace that wrote it may do so.
 * Call inside a transaction.
 */
final class AmendClinicalRecord
{
    public function __construct(private ConsentEvaluationService $consents) {}

    /**
     * @param  array<string, mixed>|null  $previousContent
     */
    public function handle(User $actor, PatientRecord $record, int $version, string $reasonCode, ?Carbon $eventAt, bool $enteredInError, ?array $previousContent = null): void
    {
        abort_unless($this->consents->mayWrite($actor, $record->patient_id, $record->workspace_id, $record->record_kind, $record->id),
            403, 'The patient has not allowed this.');

        // Locks the row, so the state copied below is the one that is replaced.
        PatientRecord::query()->whereKey($record->id)->lockForUpdate()->sole();
        $record->refresh();
        abort_if($record->status === ClinicalRecordStatus::EnteredInError, 409, 'This record was entered in error and cannot be changed.');
        $before = ['previous_event_at' => $record->event_at, 'previous_status' => $record->status->value, 'previous_content' => $previousContent];

        $record->changeAtVersion($version, $enteredInError
            ? ['status' => ClinicalRecordStatus::EnteredInError]
            : ['status' => ClinicalRecordStatus::Amended, 'event_at' => $eventAt ?? $record->event_at]);
        $record->amendments()->create([...$before, 'amended_by' => $actor->id, 'reason_code' => $reasonCode, 'amended_at' => now()]);
    }
}
