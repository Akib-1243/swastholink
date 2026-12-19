<?php

declare(strict_types=1);

namespace App\Modules\Finance\Claims\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a claim. */
final class StoreClaimRequest extends FormRequest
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
            'coverageId' => ['required', 'uuid', Rule::exists('insurance_coverages', 'id')],
            'invoiceId' => ['required', 'uuid', Rule::exists('invoices', 'id')],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'claimedMinor' => ['required', 'integer', 'min:0'],
            'approvedMinor' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'rejectionCode' => ['sometimes', 'nullable', 'string', 'max:64'],
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.invoiceItemId' => ['required', 'uuid', Rule::exists('invoice_items', 'id')],
            'items.*.claimedMinor' => ['required', 'integer', 'min:0'],
            'items.*.approvedMinor' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'items.*.rejectionCode' => ['sometimes', 'nullable', 'string', 'max:64'],
        ];
    }
}
