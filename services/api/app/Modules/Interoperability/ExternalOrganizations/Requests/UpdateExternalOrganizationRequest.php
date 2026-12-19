<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalOrganizations\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a external organization that may be changed. Its workspace never changes. */
final class UpdateExternalOrganizationRequest extends FormRequest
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
            'organizationId' => ['sometimes', 'nullable', 'uuid', Rule::exists('organizations', 'id')],
            'facilityId' => ['sometimes', 'nullable', 'uuid', Rule::exists('healthcare_facilities', 'id')],
            'externalKey' => ['sometimes', 'string', 'max:128'],
            'externalName' => ['sometimes', 'string', 'max:200'],
        ];
    }
}
