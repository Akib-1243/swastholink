<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\FleetManagement\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a fleet vehicle. */
final class StoreFleetVehicleRequest extends FormRequest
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
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'vehicleCode' => ['required', 'string', 'max:32'],
            'registrationNumber' => ['required', 'string', 'max:32'],
            'vehicleType' => ['required', 'string', 'max:16', Rule::in(['basic', 'advanced', 'icu', 'neonatal', 'freezer'])],
            'licenseExpiresOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
