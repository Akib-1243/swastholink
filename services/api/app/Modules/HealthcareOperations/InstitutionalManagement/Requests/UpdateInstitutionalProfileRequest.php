<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InstitutionalManagement\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a institutional profile that may be changed. Its workspace never changes. */
final class UpdateInstitutionalProfileRequest extends FormRequest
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
            'version' => ['required', 'integer', 'min:1'],
            'institutionCode' => ['sometimes', 'string', 'max:64'],
            'ownership' => ['sometimes', 'string', 'max:16', Rule::in(['government', 'private', 'ngo', 'military'])],
            'licensedBeds' => ['sometimes', 'nullable', 'integer'],
            'emergencyAvailable' => ['sometimes', 'boolean'],
        ];
    }
}
