<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreStockCountRequest extends FormRequest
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
        $today = now('Asia/Dhaka');

        return [
            'warehouseId' => ['required', 'uuid'],
            'countedOn' => ['required', 'date_format:Y-m-d', "before_or_equal:{$today->toDateString()}", "after_or_equal:{$today->copy()->subDays(30)->toDateString()}"],
            'items' => ['required', 'list', 'max:200'],
            'items.*' => ['array:batchId,countedQuantity'],
            'items.*.batchId' => ['required', 'uuid', 'distinct:ignore_case'],
            'items.*.countedQuantity' => ['required', 'numeric', 'decimal:0,3', 'between:0,1000000'],
        ];
    }
}
