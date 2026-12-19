<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Distribution\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a distribution order. */
final class StoreDistributionOrderRequest extends FormRequest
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
            'recipientId' => ['required', 'uuid', Rule::exists('organizations', 'id')],
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.batchId' => ['required', 'uuid', Rule::exists('product_batches', 'id')],
            'items.*.quantity' => ['required', 'numeric'],
        ];
    }
}
