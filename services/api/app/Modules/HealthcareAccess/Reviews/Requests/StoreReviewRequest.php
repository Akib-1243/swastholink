<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A review of a completed visit, by the patient who had it. */
final class StoreReviewRequest extends FormRequest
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
            'bookingId' => ['required_without:appointmentId', 'prohibits:appointmentId', 'nullable', 'uuid', Rule::exists('bookings', 'id')],
            'appointmentId' => ['required_without:bookingId', 'nullable', 'uuid', Rule::exists('appointments', 'id')],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'body' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'displayAnonymous' => ['sometimes', 'boolean'],
        ];
    }
}
