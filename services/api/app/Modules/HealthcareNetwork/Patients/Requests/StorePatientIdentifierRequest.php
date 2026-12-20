<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Requests;

use App\Modules\HealthcareNetwork\Patients\Models\PatientIdentifier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StorePatientIdentifierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', Rule::in(PatientIdentifier::TYPES)],
            'value' => ['required', 'string', 'max:64'],
            'issuingCountry' => ['sometimes', 'string', 'size:2'],
        ];
    }
}
