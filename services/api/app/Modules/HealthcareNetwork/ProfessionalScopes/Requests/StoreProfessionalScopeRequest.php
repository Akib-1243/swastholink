<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalScopes\Requests;

use App\Modules\HealthcareNetwork\ProfessionalScopes\Enums\ScopeCode;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Policies\ProfessionalScopePolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreProfessionalScopeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(ProfessionalScopePolicy::class)->create($this->user());
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'scopeCode' => ['required', Rule::enum(ScopeCode::class)],
            'specialtyId' => ['sometimes', 'nullable', 'uuid', Rule::exists('specialties', 'id')->where('status', 'active')],
        ];
    }
}
