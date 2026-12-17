<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Resources;

use App\Modules\SupplyChain\Inventory\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StockMovementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var StockMovement $movement */
        $movement = $this->resource;

        return [
            'id' => $movement->id,
            'warehouseId' => $movement->warehouse_id,
            'batchId' => $movement->batch_id,
            'quantityDelta' => (float) $movement->quantity_delta,
            'movementType' => $movement->movement_type->value,
            'reasonCode' => $movement->reason_code,
            'sourceType' => $movement->source_type,
            'occurredAt' => $movement->occurred_at->toIso8601ZuluString(),
            'professionalId' => $movement->mover?->professional?->id,
        ];
    }
}
