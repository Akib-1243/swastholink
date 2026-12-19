<?php

declare(strict_types=1);

namespace App\Modules\Governance\Assurance\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a assurance review. */
final class StoreAssuranceReviewRequest extends FormRequest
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
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'subjectType' => ['required', 'string', 'max:64'],
            'subjectId' => ['sometimes', 'nullable', 'uuid'],
            'outcome' => ['required', 'string', 'max:16', Rule::in(['passed', 'needs_action', 'failed'])],
            'comment' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'reviewedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
