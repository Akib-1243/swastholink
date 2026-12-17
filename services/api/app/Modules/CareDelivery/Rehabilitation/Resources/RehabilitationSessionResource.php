<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Rehabilitation\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\CareDelivery\Rehabilitation\Models\RehabilitationSession;

final class RehabilitationSessionResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var RehabilitationSession $session */
        $session = $this->resource;

        return [
            'episodeId' => $session->episode_id,
            'patientId' => $session->patientId(),
            'workspaceId' => $session->workspaceId(),
            'professionalId' => $session->professional_id,
            'sessionNumber' => $session->session_number,
            'scheduledAt' => $session->scheduled_at->toIso8601ZuluString(),
            'noteRecordId' => $session->note_record_id,
        ];
    }
}
