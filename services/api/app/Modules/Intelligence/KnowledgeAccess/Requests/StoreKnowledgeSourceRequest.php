<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\KnowledgeAccess\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body of a new knowledge source. */
final class StoreKnowledgeSourceRequest extends FormRequest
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
            'document_id' => ['required', 'uuid', Rule::exists('documents', 'id')],
            'title' => ['required', 'string', 'max:200'],
            'release' => ['required', 'string', 'max:32'],
            'review_due_on' => ['nullable', 'date'],
        ];
    }
}
