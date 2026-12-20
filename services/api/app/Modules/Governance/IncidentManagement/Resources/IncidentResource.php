<?php

declare(strict_types=1);

namespace App\Modules\Governance\IncidentManagement\Resources;

use App\Modules\Governance\IncidentManagement\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Incident
 */
final class IncidentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Incident $incident */
        $incident = $this->resource;

        return [
            'id' => $incident->id,
            'version' => $incident->version,
            'workspaceId' => $incident->workspace_id,
            'incidentNumber' => $incident->incident_number,
            'category' => $incident->category,
            // A privacy or security incident is a data breach (PDPO s.20).
            'breach' => in_array($incident->category, Incident::BREACH_CATEGORIES, true),
            'severity' => $incident->severity,
            'title' => $incident->title,
            'details' => $incident->details_encrypted,
            'occurredAt' => $incident->occurred_at?->toIso8601ZuluString(),
            'detectedAt' => $incident->detected_at?->toIso8601ZuluString(),
            'authorityNotifiedAt' => $incident->authority_notified_at?->toIso8601ZuluString(),
            'peopleNotifiedAt' => $incident->people_notified_at?->toIso8601ZuluString(),
            'closedAt' => $incident->closed_at?->toIso8601ZuluString(),
            'status' => $incident->status->value,
            'createdAt' => $incident->created_at?->toIso8601ZuluString(),
        ];
    }
}
