<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransfers\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a medical transfer. */
final class StoreMedicalTransferRequest extends FormRequest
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
            'responseId' => ['sometimes', 'nullable', 'uuid', Rule::exists('active_responses', 'id')],
            'patientId' => ['required', 'uuid', Rule::exists('patients', 'id')],
            'originFacilityId' => ['sometimes', 'nullable', 'uuid', Rule::exists('healthcare_facilities', 'id')],
            'destinationFacilityId' => ['required', 'uuid', Rule::exists('healthcare_facilities', 'id')],
            'stayId' => ['sometimes', 'nullable', 'uuid', Rule::exists('inpatient_stays', 'id')],
            'urgency' => ['required', 'string', 'max:16', Rule::in(['planned', 'urgent', 'emergency'])],
        ];
    }
}
