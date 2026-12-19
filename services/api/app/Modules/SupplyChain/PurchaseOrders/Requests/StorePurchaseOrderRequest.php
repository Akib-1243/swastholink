<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a purchase order. */
final class StorePurchaseOrderRequest extends FormRequest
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
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'caseId' => ['sometimes', 'nullable', 'uuid', Rule::exists('procurement_cases', 'id')],
            'requisitionId' => ['sometimes', 'nullable', 'uuid', Rule::exists('requisitions', 'id')],
            'supplierId' => ['required', 'uuid', Rule::exists('suppliers', 'id')],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'totalMinor' => ['required', 'integer', 'min:0'],
            'orderedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'expectedOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
