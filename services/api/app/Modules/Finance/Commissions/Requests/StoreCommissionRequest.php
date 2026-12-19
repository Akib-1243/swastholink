<?php

declare(strict_types=1);

namespace App\Modules\Finance\Commissions\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a commission. */
final class StoreCommissionRequest extends FormRequest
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
            'beneficiaryId' => ['required', 'uuid', Rule::exists('organizations', 'id')],
            'ratePercent' => ['required', 'numeric', 'min:0'],
            'amountMinor' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
        ];
    }
}
