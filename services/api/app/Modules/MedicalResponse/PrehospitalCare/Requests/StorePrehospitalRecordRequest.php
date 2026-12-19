<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\PrehospitalCare\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a prehospital record. */
final class StorePrehospitalRecordRequest extends FormRequest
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
            'recordId' => ['required', 'uuid', Rule::exists('patient_records', 'id')],
            'responseId' => ['required', 'uuid', Rule::exists('active_responses', 'id')],
            'findings' => ['required', 'string', 'max:20000'],
            'treatment' => ['sometimes', 'nullable', 'string', 'max:20000'],
        ];
    }
}
