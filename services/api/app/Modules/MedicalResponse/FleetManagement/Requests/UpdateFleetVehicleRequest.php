<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\FleetManagement\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a fleet vehicle that may be changed. Its workspace never changes. */
final class UpdateFleetVehicleRequest extends FormRequest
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
            'vehicleCode' => ['sometimes', 'string', 'max:32'],
            'registrationNumber' => ['sometimes', 'string', 'max:32'],
            'vehicleType' => ['sometimes', 'string', 'max:16', Rule::in(['basic', 'advanced', 'icu', 'neonatal', 'freezer'])],
            'licenseExpiresOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
