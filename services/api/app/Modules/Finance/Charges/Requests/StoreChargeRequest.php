<?php

declare(strict_types=1);

namespace App\Modules\Finance\Charges\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a charge. */
final class StoreChargeRequest extends FormRequest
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
            'patientId' => ['required', 'uuid', Rule::exists('patients', 'id')],
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'billingAccountId' => ['required', 'uuid', Rule::exists('billing_accounts', 'id')],
            'encounterId' => ['sometimes', 'nullable', 'uuid', Rule::exists('encounters', 'id')],
            'stayId' => ['sometimes', 'nullable', 'uuid', Rule::exists('inpatient_stays', 'id')],
            'orderItemId' => ['sometimes', 'nullable', 'uuid', Rule::exists('access_order_items', 'id')],
            'diagnosticOrderItemId' => ['sometimes', 'nullable', 'uuid', Rule::exists('diagnostic_order_items', 'id')],
            'dispenseId' => ['sometimes', 'nullable', 'uuid', Rule::exists('medication_dispenses', 'id')],
            'description' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric'],
            'unitMinor' => ['required', 'integer', 'min:0'],
            'amountMinor' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'chargedAt' => ['required', ...Timestamp::RULES],
            'voidReasonCode' => ['sometimes', 'nullable', 'string', 'max:64'],
        ];
    }
}
