<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A possible match between an outside system's patient key and patients already known here. */
final class StorePatientMatchCandidateRequest extends FormRequest
{
    public const array REASONS = ['same_name', 'same_birth_date', 'same_phone', 'same_national_id', 'same_address', 'same_guardian'];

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
            'externalSystemId' => ['required', 'uuid', Rule::exists('external_systems', 'id')],
            'externalKey' => ['required', 'string', 'max:200'],
            'firstPatientId' => ['sometimes', 'nullable', 'uuid', Rule::exists('patients', 'id'), 'different:candidatePatientId'],
            'candidatePatientId' => ['required', 'uuid', Rule::exists('patients', 'id')],
            'matchReasons' => ['required', 'array', 'min:1', 'max:6'],
            'matchReasons.*' => ['distinct', Rule::in(self::REASONS)],
        ];
    }
}
