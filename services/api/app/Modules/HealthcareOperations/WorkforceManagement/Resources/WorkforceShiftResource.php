<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WorkforceManagement\Resources;

use App\Modules\HealthcareOperations\WorkforceManagement\Models\WorkforceShift;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A workforce shift as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin WorkforceShift
 */
final class WorkforceShiftResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var WorkforceShift $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'membershipId' => $record->membership_id,
            'departmentId' => $record->department_id,
            'startsAt' => $record->starts_at?->toIso8601ZuluString(),
            'endsAt' => $record->ends_at?->toIso8601ZuluString(),
            'shiftType' => $record->shift_type,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
