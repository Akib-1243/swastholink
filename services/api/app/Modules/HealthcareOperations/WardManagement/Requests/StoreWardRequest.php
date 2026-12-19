<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WardManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a ward. Who may create it is decided by the action, from what the body points at. */
final class StoreWardRequest extends FormRequest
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
            'facilityId' => ['required', 'uuid', Rule::exists('healthcare_facilities', 'id')],
            'departmentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('departments', 'id')],
            'code' => ['required', 'string', 'max:32'],
            'name' => ['required', 'string', 'max:255'],
            'wardType' => ['required', Rule::in(['general', 'cabin', 'icu', 'hdu', 'nicu', 'maternity', 'emergency', 'isolation'])],
            'genderRule' => ['sometimes', Rule::in(['any', 'female', 'male'])],
        ];
    }
}
