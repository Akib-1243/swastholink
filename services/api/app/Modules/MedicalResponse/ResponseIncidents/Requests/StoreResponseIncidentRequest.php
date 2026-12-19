<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseIncidents\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a response incident. */
final class StoreResponseIncidentRequest extends FormRequest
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
            'responseId' => ['required', 'uuid', Rule::exists('active_responses', 'id')],
            'incidentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('incidents', 'id')],
            'eventType' => ['required', 'string', 'max:64'],
            'details' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'occurredAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
