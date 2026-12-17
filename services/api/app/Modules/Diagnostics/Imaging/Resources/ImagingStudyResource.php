<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Imaging\Resources;

use App\Modules\Diagnostics\DiagnosticOrders\Resources\DiagnosticWorkResource;
use App\Modules\Diagnostics\Imaging\Models\ImagingStudy;

final class ImagingStudyResource extends DiagnosticWorkResource
{
    protected function details(): array
    {
        /** @var ImagingStudy $study */
        $study = $this->resource;

        return [
            'studyUid' => $study->study_uid,
            'modality' => $study->modality->value,
            'bodySite' => $study->body_site,
            'performedAt' => $study->performed_at?->toIso8601ZuluString(),
        ];
    }
}
