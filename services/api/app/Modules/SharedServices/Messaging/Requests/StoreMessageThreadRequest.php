<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreMessageThreadRequest extends FormRequest
{
    /** MessagingService decides who may look. */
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
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:5000'],
            'patientId' => ['nullable', 'uuid', Rule::exists('patients', 'id')],
            'workspaceId' => ['nullable', 'uuid', Rule::exists('workspaces', 'id')],
        ];
    }
}
