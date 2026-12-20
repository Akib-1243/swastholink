<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AISettings\Requests;

use App\Modules\Governance\AIGovernance\Policies\AiGovernanceReviewPolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body of a new synthetic task setting. It always starts disabled. */
final class StoreAiSettingRequest extends FormRequest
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
            'enabled' => ['prohibited'],
        ];
    }
}
