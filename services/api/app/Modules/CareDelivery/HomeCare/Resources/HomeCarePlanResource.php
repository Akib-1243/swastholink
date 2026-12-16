<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\HomeCare\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\CareDelivery\HomeCare\Models\HomeCarePlan;

final class HomeCarePlanResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var HomeCarePlan $plan */
        $plan = $this->resource;

        return [
            'episodeId' => $plan->episode_id,
            'patientId' => $plan->patientId(),
            'workspaceId' => $plan->workspaceId(),
            'instructions' => $plan->instructions,
            'accessNotes' => $plan->access_notes_encrypted,
        ];
    }
}
