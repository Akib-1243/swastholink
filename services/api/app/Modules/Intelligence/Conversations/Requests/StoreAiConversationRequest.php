<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Conversations\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body of a new conversation with the assistant. */
final class StoreAiConversationRequest extends FormRequest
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
            'title' => ['nullable', 'string', 'max:200'],
            'workspace_id' => ['sometimes', 'nullable', 'uuid', Rule::exists('workspaces', 'id')],
        ];
    }
}
