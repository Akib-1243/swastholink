<?php

declare(strict_types=1);

namespace App\Modules\Governance\Compliance\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a compliance assessment that may be changed. Its workspace never changes. */
final class UpdateComplianceAssessmentRequest extends FormRequest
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
            'version' => ['required', 'integer', 'min:1'],
            'framework' => ['sometimes', 'string', 'max:100'],
            'assessedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'result' => ['sometimes', 'nullable', 'string', 'max:16', Rule::in(['met', 'partly_met', 'not_met'])],
            'documentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('documents', 'id')],
        ];
    }
}
