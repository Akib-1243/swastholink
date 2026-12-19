<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InpatientManagement\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a inpatient stay. Who may create it is decided by the action, from what the body points at. */
final class StoreInpatientStayRequest extends FormRequest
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
            'facilityId' => ['required', 'uuid', Rule::exists('healthcare_facilities', 'id')],
            'encounterId' => ['sometimes', 'nullable', 'uuid', Rule::exists('encounters', 'id')],
            'attendingProfessionalId' => ['sometimes', 'nullable', 'uuid', Rule::exists('professionals', 'id')],
            'admittedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'expectedDischargeOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
