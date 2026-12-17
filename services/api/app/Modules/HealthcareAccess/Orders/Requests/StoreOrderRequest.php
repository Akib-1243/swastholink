<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Orders\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A new order. The registry allows the patient, the workspace and the moment of
 * ordering, plus the lines the order is made of.
 */
final class StoreOrderRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'patientId' => ['required', 'uuid'],
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'orderedAt' => ['sometimes', ...Timestamp::RULES],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.serviceId' => ['sometimes', 'nullable', 'uuid', Rule::exists('service_catalog', 'id')],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unitPriceMinor' => ['required', 'integer', 'min:0'],
        ];
    }
}
