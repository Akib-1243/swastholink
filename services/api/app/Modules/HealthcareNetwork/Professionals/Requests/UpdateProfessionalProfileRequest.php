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
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
