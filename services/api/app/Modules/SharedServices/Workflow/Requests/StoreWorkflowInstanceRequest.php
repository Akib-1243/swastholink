<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Workflow\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a workflow instance. */
final class StoreWorkflowInstanceRequest extends FormRequest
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
            'workspaceId' => ['sometimes', 'nullable', 'uuid', Rule::exists('workspaces', 'id')],
            'workflowKey' => ['required', 'string', 'max:100'],
            'workflowVersion' => ['required', 'string', 'max:32'],
            'subjectType' => ['required', 'string', 'max:64'],
            'subjectId' => ['required', 'uuid'],
            'finishedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.stepKey' => ['required', 'string', 'max:100'],
            'items.*.position' => ['required', 'integer', 'min:0', 'max:32767'],
            'items.*.dueAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'items.*.status' => ['required', 'string', 'max:16', Rule::in(['waiting', 'open', 'done', 'skipped'])],
        ];
    }
}
