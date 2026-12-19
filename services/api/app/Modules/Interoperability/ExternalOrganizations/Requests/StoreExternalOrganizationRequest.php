<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalOrganizations\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a external organization. */
final class StoreExternalOrganizationRequest extends FormRequest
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
            'externalSystemId' => ['required', 'uuid', Rule::exists('external_systems', 'id')],
            'organizationId' => ['sometimes', 'nullable', 'uuid', Rule::exists('organizations', 'id')],
            'facilityId' => ['sometimes', 'nullable', 'uuid', Rule::exists('healthcare_facilities', 'id')],
            'externalKey' => ['required', 'string', 'max:128'],
            'externalName' => ['required', 'string', 'max:200'],
        ];
    }
}
