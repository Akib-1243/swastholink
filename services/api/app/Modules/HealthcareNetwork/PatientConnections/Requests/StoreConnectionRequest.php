<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientConnections\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Who may ask for what is decided by RequestConnection. */
final class StoreConnectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'patientId' => ['required', 'uuid'],
            'professionalId' => ['required_without:workspaceId', 'prohibits:workspaceId', 'uuid'],
            'workspaceId' => ['uuid'],
        ];
    }
}
