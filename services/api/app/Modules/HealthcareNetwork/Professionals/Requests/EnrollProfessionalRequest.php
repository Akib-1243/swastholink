<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class EnrollProfessionalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'publicName' => ['required', 'string', 'max:150'],
            'professionCode' => ['required', 'string', 'in:physician,nurse,pharmacist,dentist,lab_specialist,allied_health'],
            'credential' => ['required', 'array'],
            'credential.issuer' => ['required', 'string', 'max:150'],
            'credential.credentialType' => ['required', 'string', 'in:medical_license,nursing_license,pharmacy_license,specialty_board'],
            'credential.identifier' => ['required', 'string', 'max:120'],
        ];
    }
}
