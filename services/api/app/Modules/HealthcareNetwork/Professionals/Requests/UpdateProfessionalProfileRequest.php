<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Requests;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Professionals\Policies\ProfessionalPolicy;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Only the sent fields change. */
final class UpdateProfessionalProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(ProfessionalPolicy::class)->update($this->user(),
            app(VerifiedProfessionalQuery::class)->visibleTo($this->user())->findOrFail($this->route('id')));
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'publicName' => ['sometimes', 'required', 'string', 'max:150'],
            'professionCode' => ['sometimes', 'required', 'string', Rule::in(Professional::PROFESSIONS)],
            ...StoreProfessionalProfileRequest::specialties(),
            ...self::details(),
            'version' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * What the professional tells visitors about themselves. Not part of the review,
     * so it may change while the profile is published.
     *
     * @return array<string, list<mixed>>
     */
    public static function details(): array
    {
        return [
            'bio' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'qualificationsSummary' => ['sometimes', 'nullable', 'string', 'max:500'],
            'practiceSinceYear' => ['sometimes', 'nullable', 'integer', 'min:1950', 'max:'.now()->year],
            'publicGender' => ['sometimes', 'nullable', 'in:female,male,other'],
            'languages' => ['sometimes', 'nullable', 'array', 'list', 'max:10'],
            'languages.*' => ['string', 'distinct', 'regex:/\A[a-z]{2,3}\z/'],
            'registrationPublic' => ['sometimes', 'boolean'],
        ];
    }
}
