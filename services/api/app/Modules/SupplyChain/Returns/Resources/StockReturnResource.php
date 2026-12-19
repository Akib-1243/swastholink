<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Returns\Resources;

use App\Modules\SupplyChain\Returns\Models\StockReturn;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A stock return as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin StockReturn
 */
final class StockReturnResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var StockReturn $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'warehouseId' => $record->warehouse_id,
            'batchId' => $record->batch_id,
            'supplierId' => $record->supplier_id,
            'dispenseId' => $record->dispense_id,
            'quantity' => $record->quantity,
            'reasonCode' => $record->reason_code,
            'recordedBy' => $record->recorded_by,
            'movementId' => $record->movement_id,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
