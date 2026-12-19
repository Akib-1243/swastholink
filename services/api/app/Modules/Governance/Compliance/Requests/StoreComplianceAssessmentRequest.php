<?php

declare(strict_types=1);

namespace App\Modules\Governance\Compliance\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a compliance assessment. */
final class StoreComplianceAssessmentRequest extends FormRequest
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
            'framework' => ['required', 'string', 'max:100'],
            'assessedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'result' => ['sometimes', 'nullable', 'string', 'max:16', Rule::in(['met', 'partly_met', 'not_met'])],
            'documentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('documents', 'id')],
        ];
    }
}
