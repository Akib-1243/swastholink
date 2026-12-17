<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Requests;

use App\Modules\SupplyChain\Inventory\Enums\StockMovementType;
use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreStockMovementRequest extends FormRequest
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
        $sign = match ($this->input('movementType')) {
            StockMovementType::Receipt->value => 'gt:0',
            StockMovementType::Disposal->value => 'lt:0',
            default => 'not_in:0',
        };

        return [
            'warehouseId' => ['required', 'uuid'],
            'batchId' => ['required', 'uuid'],
            // More than zero comes in, less than zero goes out.
            'quantityDelta' => ['bail', 'required', 'numeric', 'decimal:0,3', 'between:-1000000,1000000', $sign],
            'movementType' => ['required', Rule::enum(StockMovementType::class)->only([StockMovementType::Receipt, StockMovementType::Adjustment, StockMovementType::Disposal])],
            'reasonCode' => ['required_unless:movementType,receipt', 'nullable', 'string', 'max:64', 'regex:/^[a-z][a-z0-9_]*$/D'],
            'occurredAt' => ['required', ...Timestamp::RULES, 'after:-30 days', 'before_or_equal:+5 minutes'],
            // Made by the caller. Sending it again returns the same movement, so a retry never counts twice.
            'idempotencyKey' => ['required', 'uuid'],
        ];
    }
}
