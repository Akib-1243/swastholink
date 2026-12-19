<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransportation\Resources;

use App\Modules\MedicalResponse\MedicalTransportation\Models\MedicalTransportTrip;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A medical transport trip as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin MedicalTransportTrip
 */
final class MedicalTransportTripResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var MedicalTransportTrip $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'transferId' => $record->transfer_id,
            'responseId' => $record->response_id,
            'vehicleId' => $record->vehicle_id,
            'departureAt' => $record->departure_at?->toIso8601ZuluString(),
            'arrivalAt' => $record->arrival_at?->toIso8601ZuluString(),
            'distanceKm' => $record->distance_km,
            'fareMinor' => $record->fare_minor,
            'currency' => $record->currency,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
