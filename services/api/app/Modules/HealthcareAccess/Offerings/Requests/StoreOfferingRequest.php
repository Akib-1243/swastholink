<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that offers a catalogue service from a workspace. A new offering starts as a draft. */
final class StoreOfferingRequest extends FormRequest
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
            'serviceId' => ['required', 'uuid', Rule::exists('service_catalog', 'id')],
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'facilityId' => ['sometimes', 'nullable', 'uuid', Rule::exists('healthcare_facilities', 'id')],
            'professionalId' => ['sometimes', 'nullable', 'uuid', Rule::exists('professionals', 'id')],
            'priceMinor' => ['sometimes', 'nullable', 'integer', 'min:0', 'required_with:currency'],
            'currency' => ['sometimes', 'nullable', 'string', 'regex:/^[A-Z]{3}$/D', 'required_with:priceMinor'],
            'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'durationMinutes' => ['sometimes', 'nullable', 'integer', 'min:5', 'max:1440'],
            'delivery' => ['required', Rule::in(['in_person', 'video', 'home'])],
        ];
    }
}
