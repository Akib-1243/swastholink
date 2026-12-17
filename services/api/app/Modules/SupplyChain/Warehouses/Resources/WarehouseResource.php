<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Warehouses\Resources;

use App\Modules\SupplyChain\Warehouses\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class WarehouseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Warehouse $warehouse */
        $warehouse = $this->resource;

        return [
            'id' => $warehouse->id,
            'workspaceId' => $warehouse->workspace_id,
            'facilityId' => $warehouse->facility_id,
            'code' => $warehouse->code,
            'name' => $warehouse->name,
            'warehouseType' => $warehouse->warehouse_type->value,
            'status' => $warehouse->status->value,
            'version' => $warehouse->version,
        ];
    }
}
