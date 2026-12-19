<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseIncidents\Resources;

use App\Modules\MedicalResponse\ResponseIncidents\Models\ResponseIncident;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A response incident as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ResponseIncident
 */
final class ResponseIncidentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ResponseIncident $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'responseId' => $record->response_id,
            'incidentId' => $record->incident_id,
            'eventType' => $record->event_type,
            'details' => $record->details,
            'reportedBy' => $record->reported_by,
            'occurredAt' => $record->occurred_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
