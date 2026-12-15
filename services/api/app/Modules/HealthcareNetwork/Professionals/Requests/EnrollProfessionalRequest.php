<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Requests;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class EnrollProfessionalRequest extends FormRequest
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
            'publicName' => ['required', 'string', 'max:150'],
            'professionCode' => ['required', 'string', Rule::in(Professional::PROFESSIONS)],
            'credential' => ['required', 'array'],
            'credential.issuer' => ['required', 'string', 'max:150'],
            'credential.credentialType' => ['required', 'string', Rule::in(ProfessionalCredential::TYPES)],
            'credential.identifier' => ['required', 'string', 'max:120'],
        ];
    }
}
