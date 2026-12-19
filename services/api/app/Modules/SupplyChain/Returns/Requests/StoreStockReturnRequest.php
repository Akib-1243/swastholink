<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Returns\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a stock return. */
final class StoreStockReturnRequest extends FormRequest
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
            'warehouseId' => ['required', 'uuid', Rule::exists('warehouses', 'id')],
            'batchId' => ['required', 'uuid', Rule::exists('product_batches', 'id')],
            'supplierId' => ['sometimes', 'nullable', 'uuid', Rule::exists('suppliers', 'id')],
            'dispenseId' => ['sometimes', 'nullable', 'uuid', Rule::exists('medication_dispenses', 'id')],
            'quantity' => ['required', 'numeric'],
            'reasonCode' => ['required', 'string', 'max:64'],
            'movementId' => ['sometimes', 'nullable', 'uuid', Rule::exists('stock_movements', 'id')],
        ];
    }
}
