<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\FacilityManagement\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a facility maintenance that may be changed. Its workspace never changes. */
final class UpdateFacilityMaintenanceRequest extends FormRequest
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
            'equipmentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('equipment_assets', 'id')],
            'title' => ['sometimes', 'string', 'max:200'],
            'description' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'priority' => ['sometimes', 'string', 'max:16', Rule::in(['low', 'normal', 'urgent'])],
            'dueAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
