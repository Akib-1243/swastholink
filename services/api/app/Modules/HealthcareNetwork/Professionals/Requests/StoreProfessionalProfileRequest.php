<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Requests;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Professionals\Policies\ProfessionalPolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreProfessionalProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(ProfessionalPolicy::class)->create($this->user());
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'publicName' => ['required', 'string', 'max:150'],
            'professionCode' => ['required', 'string', Rule::in(Professional::PROFESSIONS)],
            ...self::specialties(),
        ];
    }

    /**
     * @return array<string, list<mixed>>
     */
    public static function specialties(): array
    {
        return [
            'specialtyIds' => ['sometimes', 'array', 'list', 'max:10'],
            'specialtyIds.*' => ['bail', 'uuid', 'distinct:ignore_case', Rule::exists('specialties', 'id')->where('status', 'active')],
        ];
    }
}
