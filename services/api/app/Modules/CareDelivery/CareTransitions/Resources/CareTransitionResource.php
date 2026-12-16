<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTransitions\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\CareDelivery\CareTransitions\Models\CareTransition;

final class CareTransitionResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var CareTransition $transition */
        $transition = $this->resource;

        return [
            'episodeId' => $transition->episode_id,
            'episodeTitle' => $transition->episode->title,
            'patientId' => $transition->patientId(),
            'fromWorkspaceId' => $transition->from_workspace_id,
            'toWorkspaceId' => $transition->to_workspace_id,
            'answeredAt' => $transition->answered_at?->toIso8601ZuluString(),
        ];
    }
}
