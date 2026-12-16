<?php

declare(strict_types=1);

namespace App\Modules\Clinical\CarePlans\Actions;

use App\Modules\Clinical\CarePlans\Enums\CarePlanStatus;
use App\Modules\Clinical\CarePlans\Models\CarePlan;
use App\Modules\Clinical\CarePlans\Requests\ChangeCarePlanStatusRequest;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

/** The normal next step of a plan, not a correction. Call inside a transaction. */
final class ChangeCarePlanStatus
{
    public function __construct(private ConsentEvaluationService $consents) {}

    public function handle(ChangeCarePlanStatusRequest $request, ClinicalEntry $plan, CarePlanStatus $next): void
    {
        /** @var CarePlan $plan */
        /** @var User $actor */
        $actor = $request->user();
        $record = PatientRecord::query()->whereKey($plan->record_id)->lockForUpdate()->sole();
        $plan->refresh();
        abort_unless($this->consents->mayWrite($actor, $record->patient_id, $record->workspace_id, $record->record_kind, $record->id), 403, 'The patient has not allowed this.');
        abort_if($record->status === ClinicalRecordStatus::EnteredInError, 409, 'This record was entered in error and cannot be changed.');
        abort_unless($plan->status->canBecome($next), 409, "This care plan is {$plan->status->value} and cannot become {$next->value}.");

        $record->changeAtVersion($request->integer('version'), []);
        $plan->update(['status' => $next]);
        $plan->setRelation('record', $record);
    }
}
