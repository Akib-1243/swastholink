<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Receiving\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a receipt. */
final class StoreReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'purchaseOrderId' => ['required', 'uuid', Rule::exists('purchase_orders', 'id')],
            'warehouseId' => ['required', 'uuid', Rule::exists('warehouses', 'id')],
            'supplierInvoiceRef' => ['sometimes', 'nullable', 'string', 'max:64'],
            'receivedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.purchaseOrderItemId' => ['required', 'uuid', Rule::exists('purchase_order_items', 'id')],
            'items.*.batchId' => ['required', 'uuid', Rule::exists('product_batches', 'id')],
            'items.*.quantity' => ['required', 'numeric'],
            'items.*.rejectedQuantity' => ['sometimes', 'numeric'],
            'items.*.movementId' => ['sometimes', 'nullable', 'uuid', Rule::exists('stock_movements', 'id')],
        ];
    }
}
