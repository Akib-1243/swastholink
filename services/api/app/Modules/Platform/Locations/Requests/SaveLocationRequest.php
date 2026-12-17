<?php

declare(strict_types=1);

namespace App\Modules\Platform\Locations\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A location of an organization.
 *
 * The registry allows the organization, the name and the address of a place.
 * Coordinates are either both present or both absent.
 */
final class SaveLocationRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $creating = $this->isMethod('POST');
        $need = $creating ? 'bail' : 'sometimes';

        return [
            'organizationId' => [$need, 'required', 'uuid', Rule::exists('organizations', 'id')],
            'facilityId' => ['sometimes', 'nullable', 'uuid', Rule::exists('healthcare_facilities', 'id')],
            'name' => [$need, 'required', 'string', 'max:150'],
            'areaId' => ['sometimes', 'nullable', 'uuid', Rule::exists('administrative_areas', 'id')],
            'addressLine' => ['sometimes', 'nullable', 'string', 'max:300'],
            'latitude' => ['sometimes', 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['sometimes', 'nullable', 'numeric', 'between:-180,180'],
            'status' => ['sometimes', 'in:active,inactive'],
            'version' => $creating ? ['prohibited'] : ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * The stored columns. Only the allowlist above is read.
     *
     * On a change only the fields that were sent are returned, so a partial
     * update never clears a field the caller did not mention.
     *
     * @return array<string, mixed>
     */
    public function locationAttributes(): array
    {
        $attributes = [];

        foreach ([
            'organizationId' => 'organization_id',
            'facilityId' => 'facility_id',
            'name' => 'name',
            'areaId' => 'area_id',
            'addressLine' => 'address_line',
            'latitude' => 'latitude',
            'longitude' => 'longitude',
        ] as $field => $column) {
            if ($this->has($field)) {
                $attributes[$column] = $this->validated($field);
            }
        }

        return $attributes;
    }
}
