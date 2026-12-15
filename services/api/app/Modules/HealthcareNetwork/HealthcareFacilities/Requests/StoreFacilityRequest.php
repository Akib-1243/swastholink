<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareFacilities\Requests;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Policies\FacilityPolicy;
use App\Modules\HealthcareNetwork\HealthcareFacilities\Queries\FacilityQuery;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

/** Creates with POST; with PATCH only the sent fields change. */
final class StoreFacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $id = $this->isMethod('PATCH')
            ? app(FacilityQuery::class)->visibleTo($this->user())->findOrFail($this->route('id'))->healthcare_organization_id
            : $this->input('healthcareOrganizationId');
        if (! Str::isUuid($id)) {
            return true; // Reported as a validation error below.
        }
        $organization = HealthcareOrganization::query()->find($id);

        return $organization !== null && app(FacilityPolicy::class)->manage($this->user(), $organization);
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        $creating = $this->isMethod('POST');
        $need = $creating ? 'bail' : 'sometimes';

        return [
            'healthcareOrganizationId' => $creating ? ['required', 'uuid'] : ['prohibited'],
            'name' => [$need, 'required', 'string', 'max:150'],
            'district' => [$need, 'required', 'string', 'max:100'],
            'city' => ['sometimes', 'nullable', 'string', 'max:100'],
            'address' => ['sometimes', 'nullable', 'string', 'max:300'],
            'status' => $creating ? ['prohibited'] : ['sometimes', 'in:active,inactive'],
            'version' => $creating ? ['prohibited'] : ['required', 'integer', 'min:1'],
        ];
    }
}
