<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\MaternalHealth\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\PersonalHealth\MaternalHealth\Models\MaternalHealthEpisode;

final class MaternalHealthEpisodeResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var MaternalHealthEpisode $episode */
        $episode = $this->resource;

        return [
            'patientId' => $episode->patient_id,
            'workspaceId' => $episode->workspace_id,
            'leadProfessionalId' => $episode->lead_professional_id,
            'startedOn' => $episode->started_on->toDateString(),
            'lastMenstrualOn' => $episode->last_menstrual_on?->toDateString(),
            'estimatedDueOn' => $episode->estimated_due_on?->toDateString(),
            'endedOn' => $episode->ended_on?->toDateString(),
            'outcomeCode' => $episode->outcome_code,
        ];
    }
}
