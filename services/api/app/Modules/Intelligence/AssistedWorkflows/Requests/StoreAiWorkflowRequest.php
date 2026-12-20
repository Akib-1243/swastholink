<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedWorkflows\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body of a new workflow definition. */
final class StoreAiWorkflowRequest extends FormRequest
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
            'workspace_id' => ['sometimes', 'nullable', 'uuid', Rule::exists('workspaces', 'id')],
            'workflow_key' => ['required', 'string', 'max:100'],
            'release' => ['required', 'string', 'max:32'],
            'definition' => ['required', 'array'],
        ];
    }
}
