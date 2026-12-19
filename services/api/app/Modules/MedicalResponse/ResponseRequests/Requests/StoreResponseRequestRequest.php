<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseRequests\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a response request. */
final class StoreResponseRequestRequest extends FormRequest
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
            'patientId' => ['sometimes', 'nullable', 'uuid', Rule::exists('patients', 'id')],
            'callbackPhone' => ['required', 'string', 'max:20000'],
            'locationText' => ['required', 'string', 'max:20000'],
            'areaId' => ['sometimes', 'nullable', 'uuid', Rule::exists('administrative_areas', 'id')],
            'latitude' => ['sometimes', 'nullable', 'numeric'],
            'longitude' => ['sometimes', 'nullable', 'numeric'],
            'accuracyM' => ['sometimes', 'nullable', 'integer'],
            'situationText' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'requestedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'idempotencyKey' => ['required', 'string', 'min:8', 'max:128'],
        ];
    }
}
