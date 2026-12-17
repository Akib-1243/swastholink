<?php

declare(strict_types=1);

namespace App\Modules\Governance\Disputes\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A new dispute.
 *
 * A dispute is about exactly one thing: a complaint, an invoice or a payment.
 */
final class StoreDisputeRequest extends FormRequest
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
            'complaintId' => ['sometimes', 'nullable', 'uuid', Rule::exists('complaints', 'id')],
            'invoiceId' => ['sometimes', 'nullable', 'uuid', Rule::exists('invoices', 'id')],
            'paymentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('payments', 'id')],
            'details' => ['required', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'details.required' => 'Say what the dispute is about.',
        ];
    }
}
