<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Resources;

use App\Modules\SupplyChain\PurchaseOrders\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PurchaseOrder
 */
final class PurchaseOrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var PurchaseOrder $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'status' => $record->status->value,
            'version' => $record->version,
            'approvedBy' => $record->approved_by,
            'orderedAt' => $record->ordered_at?->toIso8601ZuluString(),
            'orderedBy' => $record->ordered_by,
        ];
    }
}
