<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Distribution\Resources;

use App\Modules\SupplyChain\Distribution\Models\DistributionOrder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A distribution order as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin DistributionOrder
 */
final class DistributionOrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var DistributionOrder $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'warehouseId' => $record->warehouse_id,
            'recipientId' => $record->recipient_id,
            'orderNumber' => $record->order_number,
            'requestedBy' => $record->requested_by,
            'dispatchedAt' => $record->dispatched_at?->toIso8601ZuluString(),
            'deliveredAt' => $record->delivered_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
