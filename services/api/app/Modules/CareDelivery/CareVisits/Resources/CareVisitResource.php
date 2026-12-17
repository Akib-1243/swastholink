<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareVisits\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\CareDelivery\CareVisits\Models\CareVisit;

final class CareVisitResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var CareVisit $visit */
        $visit = $this->resource;

        return [
            'episodeId' => $visit->episode_id,
            'patientId' => $visit->patientId(),
            'workspaceId' => $visit->workspaceId(),
            'professionalId' => $visit->professional_id,
            'scheduledAt' => $visit->scheduled_at->toIso8601ZuluString(),
            'arrivedAt' => $visit->arrived_at?->toIso8601ZuluString(),
            'finishedAt' => $visit->finished_at?->toIso8601ZuluString(),
            'encounterId' => $visit->encounter_id,
        ];
    }
}
