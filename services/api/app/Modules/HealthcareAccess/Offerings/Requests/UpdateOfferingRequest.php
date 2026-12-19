<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The fields of an offering its workspace may change. The service and workspace never change. */
final class UpdateOfferingRequest extends FormRequest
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
            'facilityId' => ['sometimes', 'nullable', 'uuid', Rule::exists('healthcare_facilities', 'id')],
            'professionalId' => ['sometimes', 'nullable', 'uuid', Rule::exists('professionals', 'id')],
            'priceMinor' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'currency' => ['sometimes', 'nullable', 'string', 'regex:/^[A-Z]{3}$/D'],
            'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'durationMinutes' => ['sometimes', 'nullable', 'integer', 'min:5', 'max:1440'],
            'delivery' => ['sometimes', Rule::in(['in_person', 'video', 'home'])],
            'publicationStatus' => ['sometimes', Rule::in(['draft', 'published', 'suspended'])],
        ];
    }
}
