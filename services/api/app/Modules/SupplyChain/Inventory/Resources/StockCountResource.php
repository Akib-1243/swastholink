<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Resources;

use App\Modules\SupplyChain\Inventory\Models\StockCount;
use App\Modules\SupplyChain\Inventory\Models\StockCountItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StockCountResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var StockCount $count */
        $count = $this->resource;

        return [
            'id' => $count->id,
            'workspaceId' => $count->warehouse->workspace_id,
            'warehouseId' => $count->warehouse_id,
            'countedOn' => $count->counted_on->toDateString(),
            'countedByProfessionalId' => $count->counter?->professional?->id,
            'approvedByProfessionalId' => $count->approver?->professional?->id,
            'items' => $count->items->map(fn (StockCountItem $item): array => [
                'batchId' => $item->batch_id,
                'productName' => $item->batch->product->name,
                'lotNumber' => $item->batch->lot_number,
                'unit' => $item->batch->product->unit,
                'expectedQuantity' => (float) $item->expected_quantity,
                'countedQuantity' => (float) $item->counted_quantity,
                'difference' => $item->difference(),
            ])->values()->all(),
            'status' => $count->status->value,
            'version' => $count->version,
        ];
    }
}
