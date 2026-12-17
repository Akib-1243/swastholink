<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticResults\Services;

use App\Modules\Clinical\Observations\Models\Observation;
use App\Modules\Clinical\PatientRecords\Queries\LongitudinalClinicalRecordQuery;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordAccessLog;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordContents;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\PersonalHealth\HealthTimeline\Resources\HealthRecordResource;
use Illuminate\Http\Request;

/** The measured values of a report. They need their own consent, so a reader may see fewer than `observationIds`. */
final class ReportedValues
{
    public function __construct(private LongitudinalClinicalRecordQuery $records, private ClinicalRecordContents $contents, private ClinicalRecordAccessLog $log) {}

    /**
     * @return array<int|string, mixed>
     */
    public function of(Request $request, DiagnosticReport $report): array
    {
        $workspace = $request->validate(['workspaceId' => 'sometimes|uuid'])['workspaceId'] ?? null;
        $values = $this->records->readableBy($request->user(), $workspace)->current()
            ->whereIn('patient_records.id', Observation::query()
                ->whereIn('id', $report->items()->reorder()->select('observation_id'))->select('record_id'))
            ->orderBy('event_at')->orderBy('id')->get();
        $this->contents->load($values);
        $this->log->opened($request, $values);

        return HealthRecordResource::collection($values)->resolve($request);
    }
}
