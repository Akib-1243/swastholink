<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Requests;

use App\Modules\HealthcareNetwork\ProfessionalPractice\Enums\AffiliationType;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Policies\ProfessionalPracticePolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class StoreProfessionalPracticeRequest extends FormRequest
{
    /** A malformed id is left to the rules, which answer 422. */
    public function authorize(): bool
    {
        $id = $this->input('workspaceId');

        return ! Str::isUuid($id) || app(ProfessionalPracticePolicy::class)->create($this->user(), $id);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'workspaceId' => ['required', 'uuid'],
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
            'departmentId' => ['sometimes', 'nullable', 'uuid'],
            'affiliationType' => ['required', Rule::enum(AffiliationType::class)],
            'startsOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'endsOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after_or_equal:startsOn'],
        ];
    }
}
