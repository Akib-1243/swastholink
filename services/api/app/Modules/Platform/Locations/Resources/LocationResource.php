<?php

declare(strict_types=1);

namespace App\Modules\Platform\Locations\Resources;

use App\Modules\Platform\Locations\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Location
 */
final class LocationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Location $location */
        $location = $this->resource;
        $area = $location->area;

        return [
            'id' => $location->id,
            'organizationId' => $location->organization_id,
            'facilityId' => $location->facility_id,
            'name' => $location->name,
            'area' => $area === null ? null : ['id' => $area->id, 'level' => $area->level, 'name' => $area->name_en],
            'addressLine' => $location->address_line,
            'latitude' => $location->latitude === null ? null : (float) $location->latitude,
            'longitude' => $location->longitude === null ? null : (float) $location->longitude,
            'status' => $location->status,
            'version' => $location->version,
        ];
    }
}
