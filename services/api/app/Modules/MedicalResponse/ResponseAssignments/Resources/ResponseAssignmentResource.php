<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseAssignments\Resources;

use App\Modules\MedicalResponse\ResponseAssignments\Models\ResponseAssignment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A response assignment as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ResponseAssignment
 */
final class ResponseAssignmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ResponseAssignment $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'responseId' => $record->response_id,
            'responderId' => $record->responder_id,
            'vehicleId' => $record->vehicle_id,
            'assignedBy' => $record->assigned_by,
            'assignedAt' => $record->assigned_at?->toIso8601ZuluString(),
            'acceptedAt' => $record->accepted_at?->toIso8601ZuluString(),
            'releasedAt' => $record->released_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
