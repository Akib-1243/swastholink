<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a financial reconciliation. */
final class StoreFinancialReconciliationRequest extends FormRequest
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
            'settlementId' => ['sometimes', 'nullable', 'uuid', Rule::exists('settlements', 'id')],
            'periodStart' => ['required', 'date_format:Y-m-d'],
            'periodEnd' => ['required', 'date_format:Y-m-d'],
            'expectedMinor' => ['required', 'integer', 'min:0'],
            'actualMinor' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:20000'],
        ];
    }
}
