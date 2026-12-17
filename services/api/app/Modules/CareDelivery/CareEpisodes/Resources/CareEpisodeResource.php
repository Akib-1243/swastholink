<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Resources;

use App\Modules\CareDelivery\CareEpisodes\Models\CareEpisode;

final class CareEpisodeResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var CareEpisode $episode */
        $episode = $this->resource;

        return [
            'patientId' => $episode->patient_id,
            'workspaceId' => $episode->workspace_id,
            'enrollmentId' => $episode->enrollment_id,
            'leadProfessionalId' => $episode->lead_professional_id,
            'title' => $episode->title,
            'startsAt' => $episode->starts_at->toIso8601ZuluString(),
            'endsAt' => $episode->ends_at?->toIso8601ZuluString(),
        ];
    }
}
