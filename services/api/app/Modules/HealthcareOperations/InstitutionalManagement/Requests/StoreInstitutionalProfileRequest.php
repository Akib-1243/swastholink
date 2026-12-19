<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InstitutionalManagement\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a institutional profile. */
final class StoreInstitutionalProfileRequest extends FormRequest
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
            'organizationId' => ['required', 'uuid', Rule::exists('organizations', 'id')],
            'institutionCode' => ['required', 'string', 'max:64'],
            'ownership' => ['required', 'string', 'max:16', Rule::in(['government', 'private', 'ngo', 'military'])],
            'licensedBeds' => ['sometimes', 'nullable', 'integer'],
            'emergencyAvailable' => ['sometimes', 'boolean'],
        ];
    }
}
