<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\FollowUps\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\CareDelivery\FollowUps\Models\FollowUp;

final class FollowUpResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var FollowUp $followUp */
        $followUp = $this->resource;

        return [
            'patientId' => $followUp->patient_id,
            'workspaceId' => $followUp->workspace_id,
            'episodeId' => $followUp->episode_id,
            'sourceEncounterId' => $followUp->source_encounter_id,
            'appointmentId' => $followUp->appointment_id,
            'reason' => $followUp->reason,
            'dueOn' => $followUp->due_on->toDateString(),
        ];
    }
}
