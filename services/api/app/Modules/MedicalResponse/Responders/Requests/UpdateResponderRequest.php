<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Responders\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a responder that may be changed. Its workspace never changes. */
final class UpdateResponderRequest extends FormRequest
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
            'professionalId' => ['sometimes', 'nullable', 'uuid', Rule::exists('professionals', 'id')],
            'responderType' => ['sometimes', 'string', 'max:16', Rule::in(['driver', 'paramedic', 'nurse', 'doctor', 'dispatcher'])],
            'certificationExpiresOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
