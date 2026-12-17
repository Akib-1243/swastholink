<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticQuality\Actions;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Diagnostics\DiagnosticOrders\Services\DiagnosticOrderAccess;
use App\Modules\Diagnostics\DiagnosticQuality\Models\DiagnosticQualityReview;
use App\Modules\Diagnostics\DiagnosticQuality\Requests\StoreDiagnosticQualityReviewRequest;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

/** Call inside a transaction. */
final class CreateDiagnosticQualityReview
{
    public function __construct(private ConsentEvaluationService $consents, private DiagnosticOrderAccess $access) {}

    public function handle(StoreDiagnosticQualityReviewRequest $request, User $user): DiagnosticQualityReview
    {
        $report = DiagnosticReport::query()->whereIn('record_id', $this->consents->readable($user)->select('patient_records.id'))
            ->findOrFail($request->string('reportId')->toString());
        $record = $report->record()->lockForUpdate()->sole();
        $this->access->authorizeClinician($user, $record->patient_id, $record->workspace_id, $record->id);
        abort_if($record->authored_by === $user->id || $record->amendments()->where('amended_by', $user->id)->exists(), 403,
            'Someone who did not write this report must review it.');
        abort_if($record->status === ClinicalRecordStatus::EnteredInError, 409, 'This report was entered in error.');

        return DiagnosticQualityReview::query()->create([
            'report_id' => $report->id,
            'reviewer_id' => $user->id,
            'outcome' => $request->validated('outcome'),
            'comment' => $request->validated('comment'),
            'reviewed_at' => now(),
        ]);
    }
}
