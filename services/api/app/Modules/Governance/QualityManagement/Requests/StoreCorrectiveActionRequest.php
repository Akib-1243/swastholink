<?php

declare(strict_types=1);

namespace App\Modules\Governance\QualityManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A new corrective action.
 *
 * The action answers exactly one thing: a quality event, a risk or an
 * incident.
 */
final class StoreCorrectiveActionRequest extends FormRequest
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
            'qualityEventId' => ['sometimes', 'nullable', 'uuid', Rule::exists('quality_events', 'id')],
            'incidentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('incidents', 'id')],
            'riskId' => ['sometimes', 'nullable', 'uuid', Rule::exists('risk_register', 'id')],
            'title' => ['required', 'string', 'max:200'],
            'ownerId' => ['required', 'uuid', Rule::exists('users', 'id')],
            'dueOn' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
