<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreMessageThreadRequest extends FormRequest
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
            'workspaceId' => ['required', 'uuid'],
            'patientId' => ['required', 'uuid'],
            // The patient names who should answer. A professional may name one colleague who joins.
            'professionalId' => ['sometimes', 'nullable', 'uuid'],
            'appointmentId' => ['sometimes', 'nullable', 'uuid'],
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:4000'],
        ];
    }
}
