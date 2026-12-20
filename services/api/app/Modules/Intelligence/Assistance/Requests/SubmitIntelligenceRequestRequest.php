<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Requests;

use App\Modules\Intelligence\Assistance\Enums\IntelligenceTaskType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body of a new bounded intelligence request. */
final class SubmitIntelligenceRequestRequest extends FormRequest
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
        $tasks = array_values(array_filter(
            IntelligenceTaskType::values(),
            static fn (string $task): bool => $task !== IntelligenceTaskType::DocumentExtraction->value,
        ));

        return [
            'task_type' => ['required', Rule::in($tasks)],
            'fixture' => ['required', 'in:complete,incomplete,conflict,untrusted'],
            'field' => ['sometimes', 'in:Sample label,Folder color,Review date'],
            'document_id' => ['sometimes', 'uuid', Rule::exists('documents', 'id')],
            'document_version' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
