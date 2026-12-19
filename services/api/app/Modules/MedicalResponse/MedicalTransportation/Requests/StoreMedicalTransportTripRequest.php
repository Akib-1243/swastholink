<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransportation\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a medical transport trip. */
final class StoreMedicalTransportTripRequest extends FormRequest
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
            'transferId' => ['sometimes', 'nullable', 'uuid', Rule::exists('medical_transfers', 'id')],
            'responseId' => ['sometimes', 'nullable', 'uuid', Rule::exists('active_responses', 'id')],
            'vehicleId' => ['required', 'uuid', Rule::exists('fleet_vehicles', 'id')],
            'departureAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'arrivalAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'distanceKm' => ['sometimes', 'nullable', 'numeric'],
            'fareMinor' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'currency' => ['sometimes', 'nullable', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
        ];
    }
}
