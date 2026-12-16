<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEscalations\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\CareDelivery\CareEscalations\Models\CareEscalation;

final class CareEscalationResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var CareEscalation $escalation */
        $escalation = $this->resource;

        return [
            'episodeId' => $escalation->episode_id,
            'patientId' => $escalation->patientId(),
            'workspaceId' => $escalation->workspaceId(),
            'reasonCode' => $escalation->reason_code,
            'severity' => $escalation->severity->value,
            'raisedByProfessionalId' => $escalation->raiser?->professional?->id,
            'assignedProfessionalId' => $escalation->assignee?->professional?->id,
            'raisedAt' => $escalation->raised_at->toIso8601ZuluString(),
            'acknowledgedAt' => $escalation->acknowledged_at?->toIso8601ZuluString(),
            'resolvedAt' => $escalation->resolved_at?->toIso8601ZuluString(),
        ];
    }
}
