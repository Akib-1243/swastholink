<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EquipmentManagement\Resources;

use App\Modules\HealthcareOperations\EquipmentManagement\Models\EquipmentAsset;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A equipment asset as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin EquipmentAsset
 */
final class EquipmentAssetResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var EquipmentAsset $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'facilityId' => $record->facility_id,
            'departmentId' => $record->department_id,
            'assetCode' => $record->asset_code,
            'name' => $record->name,
            'equipmentType' => $record->equipment_type,
            'serialNumber' => $record->serial_number,
            'purchasedOn' => $record->purchased_on?->toDateString(),
            'nextServiceOn' => $record->next_service_on?->toDateString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
