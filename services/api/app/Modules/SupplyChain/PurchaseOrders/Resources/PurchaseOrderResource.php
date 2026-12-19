<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Resources;

use App\Modules\SupplyChain\PurchaseOrders\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A purchase order as the API returns it. Hashes and secrets are never returned.
 *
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
            'caseId' => $record->case_id,
            'requisitionId' => $record->requisition_id,
            'supplierId' => $record->supplier_id,
            'orderNumber' => $record->order_number,
            'currency' => $record->currency,
            'totalMinor' => $record->total_minor,
            'orderedBy' => $record->ordered_by,
            'approvedBy' => $record->approved_by,
            'orderedAt' => $record->ordered_at?->toIso8601ZuluString(),
            'expectedOn' => $record->expected_on?->toDateString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
