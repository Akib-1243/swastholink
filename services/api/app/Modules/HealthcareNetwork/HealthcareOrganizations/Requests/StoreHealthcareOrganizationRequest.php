<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Requests;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Organizations\Requests\StoreOrganizationRequest;
use Illuminate\Validation\Rule;

final class StoreHealthcareOrganizationRequest extends StoreOrganizationRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'organizationType' => ['required', 'string', Rule::in(HealthcareOrganization::types())],
            'facility' => ['nullable', 'array'],
            'facility.name' => ['required_with:facility', 'string', 'max:150'],
            'facility.city' => ['nullable', 'string', 'max:100'],
        ];
    }
}
