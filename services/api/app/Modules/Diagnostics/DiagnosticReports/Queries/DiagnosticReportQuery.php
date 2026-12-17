<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticReports\Queries;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Diagnostics\DiagnosticResults\Enums\DiagnosticResultStatus;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Finished reports only. Preliminary reports and reports entered in error stay in `diagnostic-results`. */
final class DiagnosticReportQuery
{
    public function __construct(private ConsentEvaluationService $consents) {}

    /**
     * @return Builder<DiagnosticReport>
     */
    public function finished(User $user, ?string $workspaceId = null): Builder
    {
        return DiagnosticReport::query()->select('diagnostic_reports.*')->with([...ClinicalEntry::SHOWN_WITH, 'order'])
            ->join('patient_records', 'patient_records.id', '=', 'diagnostic_reports.record_id')
            ->whereIn('diagnostic_reports.record_id', $this->consents->readable($user, $workspaceId)->select('patient_records.id'))
            ->where('diagnostic_reports.report_status', DiagnosticResultStatus::Final)
            ->where('patient_records.status', '!=', ClinicalRecordStatus::EnteredInError);
    }

    /**
     * Newest first.
     *
     * @return LengthAwarePaginator<int, DiagnosticReport>
     */
    public function paginate(User $user, ?string $workspaceId, ?string $patientId, int $perPage): LengthAwarePaginator
    {
        return $this->finished($user, $workspaceId)
            ->when($patientId, fn ($q, $id) => $q->where('patient_records.patient_id', $id))
            ->orderByDesc('patient_records.event_at')->orderBy('diagnostic_reports.id')->paginate($perPage);
    }
}
