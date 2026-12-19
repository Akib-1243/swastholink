<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payables\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a payable. */
final class StorePayableRequest extends FormRequest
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
            'counterpartyId' => ['required', 'uuid', Rule::exists('organizations', 'id')],
            'purchaseOrderId' => ['sometimes', 'nullable', 'uuid', Rule::exists('purchase_orders', 'id')],
            'billReference' => ['required', 'string', 'max:64'],
            'amountMinor' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'dueAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
