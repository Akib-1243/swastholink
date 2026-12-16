<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareCoordination\Resources;

use App\Modules\CareDelivery\CareCoordination\Models\CareCoordinationCase;
use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;

final class CareCoordinationCaseResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var CareCoordinationCase $case */
        $case = $this->resource;

        return [
            'patientId' => $case->patient_id,
            'workspaceId' => $case->workspace_id,
            'episodeId' => $case->episode_id,
            'coordinatorProfessionalId' => $case->coordinator?->professional?->id,
            'summary' => $case->summary,
            'closedAt' => $case->closed_at?->toIso8601ZuluString(),
        ];
    }
}
