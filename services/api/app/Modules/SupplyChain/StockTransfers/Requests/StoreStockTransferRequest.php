<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\StockTransfers\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a stock transfer. */
final class StoreStockTransferRequest extends FormRequest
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
            'fromWarehouseId' => ['required', 'uuid', Rule::exists('warehouses', 'id')],
            'toWarehouseId' => ['required', 'uuid', Rule::exists('warehouses', 'id')],
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.batchId' => ['required', 'uuid', Rule::exists('product_batches', 'id')],
            'items.*.quantity' => ['required', 'numeric'],
            'items.*.receivedQuantity' => ['sometimes', 'nullable', 'numeric'],
        ];
    }
}
