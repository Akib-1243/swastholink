<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticReports\Resources;

use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\Diagnostics\DiagnosticResults\Resources\DiagnosticReportResource as DiagnosticResultResource;

final class DiagnosticReportResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var DiagnosticReport $report */
        $report = $this->resource;

        return ['orderId' => $report->order?->id, ...(new DiagnosticResultResource($report))->content()];
    }
}
