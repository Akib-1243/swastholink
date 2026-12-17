<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Resources;

use App\Modules\Diagnostics\DiagnosticOrders\Resources\DiagnosticWorkResource;
use App\Modules\Diagnostics\SpecimenManagement\Models\Specimen;

final class SpecimenResource extends DiagnosticWorkResource
{
    protected function details(): array
    {
        /** @var Specimen $specimen */
        $specimen = $this->resource;

        return [
            'accessionNumber' => $specimen->accession_number,
            'specimenType' => $specimen->specimen_type,
            'collectedAt' => $specimen->collected_at?->toIso8601ZuluString(),
            'collectedByProfessionalId' => $specimen->collector?->professional?->id,
            'receivedAt' => $specimen->received_at?->toIso8601ZuluString(),
            'reasonCode' => $specimen->rejected_reason_code,
        ];
    }
}
