<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreHealthcareOrganizationRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'organizationType' => ['required', 'string', 'in:hospital,clinic,diagnostic_center,pharmacy,telehealth'],
            'facility' => ['nullable', 'array'],
            'facility.name' => ['required_with:facility', 'string', 'max:150'],
            'facility.city' => ['nullable', 'string', 'max:100'],
        ];
    }
}
