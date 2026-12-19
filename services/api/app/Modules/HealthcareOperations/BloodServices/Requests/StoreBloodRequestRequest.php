<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a blood request. Who may create it is decided by the action, from what the body points at. */
final class StoreBloodRequestRequest extends FormRequest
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
            'patientId' => ['required', 'uuid', Rule::exists('patients', 'id')],
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'encounterId' => ['sometimes', 'nullable', 'uuid', Rule::exists('encounters', 'id')],
            'stayId' => ['sometimes', 'nullable', 'uuid', Rule::exists('inpatient_stays', 'id')],
            'component' => ['required', Rule::in(['whole_blood', 'red_cells', 'platelets', 'plasma', 'cryoprecipitate'])],
            'bloodGroup' => ['required', Rule::in(['A', 'B', 'AB', 'O'])],
            'rh' => ['required', Rule::in(['positive', 'negative'])],
            'unitsNeeded' => ['required', 'integer', 'min:1', 'max:20'],
            'neededAt' => ['required', ...Timestamp::RULES],
            'urgency' => ['sometimes', Rule::in(['routine', 'urgent', 'emergency'])],
        ];
    }
}
