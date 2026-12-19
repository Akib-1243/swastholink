<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\FleetManagement\Resources;

use App\Modules\MedicalResponse\FleetManagement\Models\FleetVehicle;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A fleet vehicle as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin FleetVehicle
 */
final class FleetVehicleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var FleetVehicle $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'vehicleCode' => $record->vehicle_code,
            'registrationNumber' => $record->registration_number,
            'vehicleType' => $record->vehicle_type,
            'licenseExpiresOn' => $record->license_expires_on?->toDateString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
