<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Resources;

use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperatingRoom;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin OperatingRoom
 */
final class OperatingRoomResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var OperatingRoom $room */
        $room = $this->resource;

        return [
            'id' => $room->id,
            'version' => $room->version,
            'facilityId' => $room->facility_id,
            'code' => $room->code,
            'name' => $room->name,
            'status' => $room->status->value,
            'createdAt' => $room->created_at?->toIso8601ZuluString(),
        ];
    }
}
