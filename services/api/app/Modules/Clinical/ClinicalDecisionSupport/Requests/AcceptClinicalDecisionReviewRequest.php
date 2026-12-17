<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDecisionSupport\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class AcceptClinicalDecisionReviewRequest extends FormRequest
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
            'decisionReason' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
