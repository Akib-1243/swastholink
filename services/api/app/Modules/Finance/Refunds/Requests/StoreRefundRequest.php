<?php

declare(strict_types=1);

namespace App\Modules\Finance\Refunds\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a refund. */
final class StoreRefundRequest extends FormRequest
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
            'paymentId' => ['required', 'uuid', Rule::exists('payments', 'id')],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'amountMinor' => ['required', 'integer', 'min:0'],
            'reasonCode' => ['required', 'string', 'max:64'],
            'gatewayRef' => ['sometimes', 'nullable', 'string', 'max:190'],
            'idempotencyKey' => ['required', 'string', 'min:8', 'max:128'],
        ];
    }
}
