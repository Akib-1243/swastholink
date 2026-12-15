<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticResults\Resources;

use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticResult;

/**
 * @mixin DiagnosticReport
 */
final class DiagnosticReportResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var DiagnosticReport $report */
        $report = $this->resource;

        return [
            'title' => $report->title,
            'conclusion' => $report->conclusion,
            'reportStatus' => $report->report_status->value,
            'issuedAt' => $report->issued_at?->toIso8601ZuluString(),
            'observationIds' => $report->items->map(fn (DiagnosticResult $item): string => $item->observation_id)->values()->all(),
        ];
    }
}
