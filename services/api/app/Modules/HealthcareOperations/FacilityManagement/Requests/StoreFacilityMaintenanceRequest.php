<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\FacilityManagement\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a facility maintenance. */
final class StoreFacilityMaintenanceRequest extends FormRequest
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
            'equipmentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('equipment_assets', 'id')],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'priority' => ['required', 'string', 'max:16', Rule::in(['low', 'normal', 'urgent'])],
            'dueAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
