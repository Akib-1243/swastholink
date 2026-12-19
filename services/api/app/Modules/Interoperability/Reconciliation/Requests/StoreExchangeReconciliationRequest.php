<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Reconciliation\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a exchange reconciliation. */
final class StoreExchangeReconciliationRequest extends FormRequest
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
            'exchangeId' => ['required', 'uuid', Rule::exists('exchange_transactions', 'id')],
            'differenceCode' => ['required', 'string', 'max:64'],
            'resolutionCode' => ['sometimes', 'nullable', 'string', 'max:64'],
        ];
    }
}
