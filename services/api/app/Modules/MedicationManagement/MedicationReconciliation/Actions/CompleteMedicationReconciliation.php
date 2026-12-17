<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationReconciliation\Actions;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\MedicationManagement\MedicationReconciliation\Enums\MedicationReconciliationStatus;
use App\Modules\MedicationManagement\MedicationReconciliation\Models\MedicationReconciliation;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

/** Call inside a transaction. */
final class CompleteMedicationReconciliation
{
    public function __construct(private ConsentEvaluationService $consents) {}

    public function handle(ChangeCareStatusRequest $request, User $actor, ClinicalEntry $review): void
    {
        /** @var MedicationReconciliation $review */
        $record = PatientRecord::query()->whereKey($review->record_id)->lockForUpdate()->sole();
        $review->refresh();
        abort_unless($this->consents->mayWrite($actor, $record->patient_id, $record->workspace_id, $record->record_kind, $record->id), 403, 'The patient has not allowed this.');
        abort_if($record->status === ClinicalRecordStatus::EnteredInError, 409, 'This record was entered in error and cannot be changed.');
        abort_unless($review->status === MedicationReconciliationStatus::Draft, 409, 'This review is already completed.');

        $record->changeAtVersion($request->integer('version'), []);
        $review->update(['status' => MedicationReconciliationStatus::Completed, 'reconciled_at' => now()]);
        $review->setRelation('record', $record);
    }
}
