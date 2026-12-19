<?php

declare(strict_types=1);

namespace App\Modules\Analytics\ClinicalAnalytics\Queries;

use App\Modules\Analytics\Dashboards\Services\AnalyticsPrivacyService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Counts of a workspace's own care. Never a patient, and small groups are hidden.
 * Read from the operational tables when asked; nothing is stored.
 */
final class ClinicalAnalyticsQuery
{
    public function __construct(private AnalyticsPrivacyService $privacy) {}

    /**
     * @return array<string, mixed>
     */
    public function summary(string $workspaceId, CarbonImmutable $from, CarbonImmutable $to): array
    {
        $records = DB::table('patient_records')->where('workspace_id', $workspaceId)->where('status', '!=', 'entered_in_error');
        $encounters = DB::table('encounters')->joinSub((clone $records)->select('id', 'patient_id'), 'records', 'records.id', '=', 'encounters.record_id')
            ->where('encounters.status', 'finished')->whereBetween('encounters.ended_at', [$from, $to]);
        $diagnoses = DB::table('diagnoses')->joinSub((clone $records)->select('id', 'event_at'), 'records', 'records.id', '=', 'diagnoses.record_id')
            ->whereBetween('records.event_at', [$from, $to])->groupBy('diagnoses.code')
            ->selectRaw('diagnoses.code as key, count(*) as total')->orderByDesc('total')->limit(20)->get();

        return [
            'encountersFinished' => $this->privacy->count((clone $encounters)->count()),
            'patientsSeen' => $this->privacy->count((clone $encounters)->distinct()->count('records.patient_id')),
            'prescriptionsIssued' => $this->privacy->count(DB::table('prescriptions')->joinSub((clone $records)->select('id'), 'records', 'records.id', '=', 'prescriptions.record_id')
                ->where('prescriptions.status', '!=', 'draft')->whereBetween('prescriptions.issued_at', [$from, $to])->count()),
            'topDiagnoses' => $this->privacy->breakdown($diagnoses),
        ];
    }
}
