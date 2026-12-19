<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EquipmentManagement\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a equipment asset. */
final class StoreEquipmentAssetRequest extends FormRequest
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
            'assetCode' => ['required', 'string', 'max:64'],
            'name' => ['required', 'string', 'max:150'],
            'equipmentType' => ['required', 'string', 'max:64'],
            'serialNumber' => ['sometimes', 'nullable', 'string', 'max:100'],
            'purchasedOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'nextServiceOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
