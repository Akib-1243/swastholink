<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalScopes\Requests;

use App\Modules\HealthcareNetwork\ProfessionalScopes\Enums\ProfessionalScopeStatus;
use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Approve or end a scope. Asking for a different scope needs a new request. */
final class UpdateProfessionalScopeRequest extends FormRequest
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
            'status' => ['required', Rule::in([ProfessionalScopeStatus::Approved->value, ProfessionalScopeStatus::Revoked->value])],
            'validUntil' => ['sometimes', 'nullable', 'prohibited_if:status,revoked', ...Timestamp::RULES, 'after:now'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
