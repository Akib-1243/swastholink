<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Dispatch\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a dispatch event. */
final class StoreDispatchEventRequest extends FormRequest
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
            'requestId' => ['required', 'uuid', Rule::exists('response_requests', 'id')],
            'responseId' => ['sometimes', 'nullable', 'uuid', Rule::exists('active_responses', 'id')],
            'eventType' => ['required', 'string', 'max:64'],
            'note' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'occurredAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
