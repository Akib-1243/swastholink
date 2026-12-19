<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Fulfillment\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a fulfillment event. */
final class StoreFulfillmentEventRequest extends FormRequest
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
            'orderItemId' => ['required', 'uuid', Rule::exists('access_order_items', 'id')],
            'eventType' => ['required', 'string', 'max:16', Rule::in(['accepted', 'started', 'completed', 'failed', 'cancelled'])],
            'note' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'occurredAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
