<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Requests;

use App\Modules\HealthcareNetwork\ProfessionalPractice\Enums\AffiliationStatus;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Enums\AffiliationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Change the details, confirm the place of work, or end it. */
final class UpdateProfessionalPracticeRequest extends FormRequest
{
    public const array COLUMNS = [
        'facilityId' => 'facility_id', 'departmentId' => 'department_id', 'affiliationType' => 'affiliation_type',
        'startsOn' => 'starts_on', 'endsOn' => 'ends_on',
    ];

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
            'status' => ['sometimes', Rule::in([AffiliationStatus::Active->value, AffiliationStatus::Ended->value])],
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
            'departmentId' => ['sometimes', 'nullable', 'uuid'],
            'affiliationType' => ['sometimes', 'required', Rule::enum(AffiliationType::class)],
            'startsOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'endsOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * The sent details under their column names.
     *
     * @return array<string, mixed>
     */
    public function columns(): array
    {
        $columns = [];
        foreach ($this->safe()->only(array_keys(self::COLUMNS)) as $field => $value) {
            $columns[self::COLUMNS[$field]] = $value;
        }

        return $columns;
    }
}
