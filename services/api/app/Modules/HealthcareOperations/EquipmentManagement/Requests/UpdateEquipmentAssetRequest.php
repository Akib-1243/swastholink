<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EquipmentManagement\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a equipment asset that may be changed. Its workspace never changes. */
final class UpdateEquipmentAssetRequest extends FormRequest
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
            'departmentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('departments', 'id')],
            'assetCode' => ['sometimes', 'string', 'max:64'],
            'name' => ['sometimes', 'string', 'max:150'],
            'equipmentType' => ['sometimes', 'string', 'max:64'],
            'serialNumber' => ['sometimes', 'nullable', 'string', 'max:100'],
            'purchasedOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'nextServiceOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
