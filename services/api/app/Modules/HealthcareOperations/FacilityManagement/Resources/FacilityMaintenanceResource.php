<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\FacilityManagement\Resources;

use App\Modules\HealthcareOperations\FacilityManagement\Models\FacilityMaintenance;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A facility maintenance as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin FacilityMaintenance
 */
final class FacilityMaintenanceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var FacilityMaintenance $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'facilityId' => $record->facility_id,
            'equipmentId' => $record->equipment_id,
            'title' => $record->title,
            'description' => $record->description,
            'priority' => $record->priority,
            'reportedBy' => $record->reported_by,
            'assignedTo' => $record->assigned_to,
            'dueAt' => $record->due_at?->toIso8601ZuluString(),
            'completedAt' => $record->completed_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
