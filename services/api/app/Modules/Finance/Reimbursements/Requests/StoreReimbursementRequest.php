<?php

declare(strict_types=1);

namespace App\Modules\Finance\Reimbursements\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a reimbursement. */
final class StoreReimbursementRequest extends FormRequest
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
            'claimId' => ['required', 'uuid', Rule::exists('claims', 'id')],
            'paymentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('payments', 'id')],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'amountMinor' => ['required', 'integer', 'min:0'],
        ];
    }
}
