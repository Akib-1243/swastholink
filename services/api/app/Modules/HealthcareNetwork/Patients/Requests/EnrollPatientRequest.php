<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class EnrollPatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'displayName' => ['required', 'string', 'max:150'],
            'birthDate' => ['nullable', 'date', 'before_or_equal:today'],
            'administrativeGender' => ['nullable', 'string', 'in:female,male,other,unknown'],
        ];
    }
}
