<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthPassport\Requests;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Patients\Policies\PatientPolicy;
use App\Modules\PersonalHealth\HealthProfiles\Enums\HealthSection;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GenerateHealthPassportRequest extends FormRequest
{
    /** Only the patient chooses what their passport holds. */
    public function authorize(PatientPolicy $policy): bool
    {
        $actor = $this->user();
        $patient = Patient::query()->find($this->route('patientId'));

        return $actor instanceof User && $patient instanceof Patient && $policy->update($actor, $patient);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'sections' => ['sometimes', 'array', 'list', 'min:1'],
            'sections.*' => ['distinct', Rule::enum(HealthSection::class)],
        ];
    }

    /**
     * Every section when none is named.
     *
     * @return list<HealthSection>
     */
    public function sections(): array
    {
        /** @var list<string>|null $sections */
        $sections = $this->validated('sections');

        return $sections === null ? HealthSection::cases() : array_map(HealthSection::from(...), $sections);
    }
}
