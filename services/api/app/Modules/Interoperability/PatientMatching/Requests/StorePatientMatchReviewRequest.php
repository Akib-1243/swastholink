<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a patient match review. */
final class StorePatientMatchReviewRequest extends FormRequest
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
            'externalSystemId' => ['sometimes', 'nullable', 'uuid', Rule::exists('external_systems', 'id')],
            'externalKey' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'firstPatientId' => ['sometimes', 'nullable', 'uuid', Rule::exists('patients', 'id')],
            'candidatePatientId' => ['sometimes', 'nullable', 'uuid', Rule::exists('patients', 'id')],
            'matchReasons' => ['required', 'array'],
        ];
    }
}
