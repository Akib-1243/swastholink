<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a operation booking. Who may create it is decided by the action, from what the body points at. */
final class StoreOperationBookingRequest extends FormRequest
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
            'roomId' => ['required', 'uuid', Rule::exists('operating_rooms', 'id')],
            'patientId' => ['required', 'uuid', Rule::exists('patients', 'id')],
            'stayId' => ['sometimes', 'nullable', 'uuid', Rule::exists('inpatient_stays', 'id')],
            'encounterId' => ['sometimes', 'nullable', 'uuid', Rule::exists('encounters', 'id')],
            'leadProfessionalId' => ['required', 'uuid', Rule::exists('professionals', 'id')],
            'procedureDisplay' => ['required', 'string', 'max:255'],
            'startsAt' => ['required', ...Timestamp::RULES],
            'endsAt' => ['required', ...Timestamp::RULES, 'after:startsAt'],
            'consentDocumentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('documents', 'id')],
        ];
    }
}
