<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Responders\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a responder. */
final class StoreResponderRequest extends FormRequest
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
            'membershipId' => ['required', 'uuid', Rule::exists('memberships', 'id')],
            'professionalId' => ['sometimes', 'nullable', 'uuid', Rule::exists('professionals', 'id')],
            'responderType' => ['required', 'string', 'max:16', Rule::in(['driver', 'paramedic', 'nurse', 'doctor', 'dispatcher'])],
            'certificationExpiresOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
