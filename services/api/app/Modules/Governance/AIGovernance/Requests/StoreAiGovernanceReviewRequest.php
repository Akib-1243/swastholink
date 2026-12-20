<?php

declare(strict_types=1);

namespace App\Modules\Governance\AIGovernance\Requests;

use App\Modules\Governance\AIGovernance\Policies\AiGovernanceReviewPolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body of a new governance decision about one synthetic AI task. */
final class StoreAiGovernanceReviewRequest extends FormRequest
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
            'task_type' => ['required', Rule::in(AiGovernanceReviewPolicy::TASKS)],
            'decision' => ['required', 'in:approved,rejected,suspended'],
            'revision' => ['required', 'integer', 'min:0'],
            'reviewer_id' => ['prohibited'],
            'model_key' => ['sometimes', 'string', 'max:100'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
