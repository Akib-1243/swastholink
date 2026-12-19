<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\StockTransfers\Resources;

use App\Modules\SupplyChain\StockTransfers\Models\StockTransfer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A stock transfer as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin StockTransfer
 */
final class StockTransferResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var StockTransfer $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'fromWarehouseId' => $record->from_warehouse_id,
            'toWarehouseId' => $record->to_warehouse_id,
            'transferNumber' => $record->transfer_number,
            'requestedBy' => $record->requested_by,
            'sentAt' => $record->sent_at?->toIso8601ZuluString(),
            'receivedAt' => $record->received_at?->toIso8601ZuluString(),
            'receivedBy' => $record->received_by,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
