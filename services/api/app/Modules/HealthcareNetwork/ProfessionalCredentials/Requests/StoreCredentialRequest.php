<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Requests;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Policies\CredentialPolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreCredentialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(CredentialPolicy::class)->create($this->user());
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'issuer' => ['required', 'string', 'max:150'],
            'credentialType' => ['required', 'string', Rule::in(ProfessionalCredential::TYPES)],
            'identifier' => ['required', 'string', 'max:120'],
            'expiresOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after:today'],
        ];
    }
}
