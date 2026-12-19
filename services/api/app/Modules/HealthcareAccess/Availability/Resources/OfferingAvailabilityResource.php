<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Availability\Resources;

use App\Modules\HealthcareAccess\Availability\Models\OfferingAvailability;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A offering availability as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin OfferingAvailability
 */
final class OfferingAvailabilityResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var OfferingAvailability $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'serviceOfferingId' => $record->service_offering_id,
            'startsAt' => $record->starts_at?->toIso8601ZuluString(),
            'endsAt' => $record->ends_at?->toIso8601ZuluString(),
            'capacity' => $record->capacity,
            'bookedCount' => $record->booked_count,
            'status' => $record->status,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
