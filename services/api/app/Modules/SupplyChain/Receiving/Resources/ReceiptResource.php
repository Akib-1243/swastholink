<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Receiving\Resources;

use App\Modules\SupplyChain\Receiving\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A receipt as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Receipt
 */
final class ReceiptResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Receipt $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'purchaseOrderId' => $record->purchase_order_id,
            'warehouseId' => $record->warehouse_id,
            'receiptNumber' => $record->receipt_number,
            'supplierInvoiceRef' => $record->supplier_invoice_ref,
            'receivedBy' => $record->received_by,
            'receivedAt' => $record->received_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
