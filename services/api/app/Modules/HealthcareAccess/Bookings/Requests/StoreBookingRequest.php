<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Bookings\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A new booking. The registry allows only the patient, the offering and the
 * appointment, so nothing else is accepted.
 */
final class StoreBookingRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'patientId' => ['required', 'uuid'],
            'serviceOfferingId' => ['sometimes', 'nullable', 'uuid', Rule::exists('service_offerings', 'id')],
            'appointmentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('appointments', 'id')],
            'patientNote' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
