<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Requests;

use App\Modules\HealthcareNetwork\Patients\Policies\PatientPolicy;
use App\Modules\HealthcareNetwork\Patients\Queries\PatientQuery;
use Illuminate\Foundation\Http\FormRequest;

/** Only the sent fields change. */
final class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        $patient = app(PatientQuery::class)->visibleTo($this->user())->findOrFail($this->route('id'));

        return app(PatientPolicy::class)->update($this->user(), $patient);
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'displayName' => ['sometimes', 'required', 'string', 'max:150'],
            'birthDate' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'administrativeGender' => ['sometimes', 'nullable', 'string', 'in:female,male,other,unknown'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function attributesToSave(): array
    {
        $attributes = [];
        foreach (['displayName' => 'display_name', 'birthDate' => 'birth_date', 'administrativeGender' => 'administrative_gender'] as $field => $column) {
            if ($this->has($field)) {
                $attributes[$column] = $this->validated($field);
            }
        }

        return $attributes;
    }
}
