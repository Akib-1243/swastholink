<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Resources;

use App\Modules\SupplyChain\Inventory\Models\StockBalance;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StockBalanceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var StockBalance $balance */
        $balance = $this->resource;
        $batch = $balance->batch;

        return [
            'id' => $balance->id,
            'workspaceId' => $balance->warehouse->workspace_id,
            'warehouseId' => $balance->warehouse_id,
            'warehouseName' => $balance->warehouse->name,
            'productId' => $batch->product_id,
            'productName' => $batch->product->name,
            'batchId' => $batch->id,
            'lotNumber' => $batch->lot_number,
            'expiresOn' => $batch->expires_on?->toDateString(),
            'isExpired' => $batch->expiredOn(now()),
            'batchStatus' => $batch->status->value,
            'quantity' => (float) $balance->quantity,
            'unit' => $batch->product->unit,
            'updatedAt' => $balance->updated_at?->toIso8601ZuluString(),
        ];
    }
}
