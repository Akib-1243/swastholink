<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Laboratory\Resources;

use App\Modules\Diagnostics\DiagnosticOrders\Resources\DiagnosticWorkResource;
use App\Modules\Diagnostics\Laboratory\Models\LaboratoryWorkItem;

final class LaboratoryWorkItemResource extends DiagnosticWorkResource
{
    protected function details(): array
    {
        /** @var LaboratoryWorkItem $work */
        $work = $this->resource;

        return [
            'specimenId' => $work->specimen_id,
            'bench' => $work->bench,
            'assignedProfessionalId' => $work->assignee?->professional?->id,
            'startedAt' => $work->started_at?->toIso8601ZuluString(),
            'finishedAt' => $work->finished_at?->toIso8601ZuluString(),
        ];
    }
}
