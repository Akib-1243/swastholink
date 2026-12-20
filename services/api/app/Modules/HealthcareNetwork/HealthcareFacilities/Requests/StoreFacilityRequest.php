<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareFacilities\Requests;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Policies\FacilityPolicy;
use App\Modules\HealthcareNetwork\HealthcareFacilities\Queries\FacilityQuery;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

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
     * @return array<string, list<mixed>>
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
            'phone' => ['sometimes', 'nullable', 'string', 'max:32', 'regex:/\A\+?[0-9][0-9 ()-]{4,31}\z/'],
            // Up to three opening windows a day, in Dhaka time; a place open all night sets open24Hours.
            'openingHours' => ['sometimes', 'nullable', 'array', 'max:21'],
            'openingHours.*' => ['array:weekday,opens,closes'],
            'openingHours.*.weekday' => ['required', 'integer', 'between:0,6'],
            'openingHours.*.opens' => ['required', 'date_format:H:i'],
            'openingHours.*.closes' => ['required', 'date_format:H:i'],
            'open24Hours' => ['sometimes', 'boolean'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'status' => $creating ? ['prohibited'] : ['sometimes', 'in:active,inactive'],
            'version' => $creating ? ['prohibited'] : ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            foreach ((array) $this->input('openingHours', []) as $index => $window) {
                if (is_array($window) && is_string($window['opens'] ?? null) && is_string($window['closes'] ?? null) && $window['closes'] <= $window['opens']) {
                    $validator->errors()->add("openingHours.{$index}.closes", 'Closing time must be after opening time.');
                }
            }
        }];
    }

    /**
     * The validated fields under their column names.
     *
     * @return array<string, mixed>
     */
    public function columns(): array
    {
        $names = ['openingHours' => 'opening_hours', 'open24Hours' => 'open_24_hours'];
        $columns = [];
        foreach ($this->safe()->except(['healthcareOrganizationId', 'version']) as $field => $value) {
            $columns[$names[$field] ?? $field] = $field === 'openingHours' && is_array($value)
                ? array_map(fn (array $window): array => ['weekday' => (int) $window['weekday'], 'opens' => $window['opens'], 'closes' => $window['closes']], array_values($value))
                : $value;
        }

        return $columns;
    }
}
