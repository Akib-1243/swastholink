<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\PatientEngagement\Resources;

use App\Modules\CareDelivery\PatientEngagement\Models\PatientEngagementEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class PatientEngagementEventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var PatientEngagementEvent $event */
        $event = $this->resource;

        return [
            'id' => $event->id,
            'patientId' => $event->patient_id,
            'workspaceId' => $event->workspace_id,
            'channel' => $event->channel->value,
            'eventType' => $event->event_type,
            'occurredAt' => $event->occurred_at->toIso8601ZuluString(),
            'recordedByProfessionalId' => $event->recorder?->professional?->id,
            'createdAt' => $event->created_at?->toIso8601ZuluString(),
        ];
    }
}
