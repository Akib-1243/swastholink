<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedTasks\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body of a new assisted task. */
final class StoreAiTaskRequest extends FormRequest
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
            'ai_request_id' => ['required', 'uuid', Rule::exists('ai_requests', 'id')],
            'workspace_id' => ['sometimes', 'nullable', 'uuid', Rule::exists('workspaces', 'id')],
            'assigned_to' => ['sometimes', 'nullable', 'uuid', Rule::exists('users', 'id')],
            'title' => ['required', 'string', 'max:200'],
        ];
    }
}
