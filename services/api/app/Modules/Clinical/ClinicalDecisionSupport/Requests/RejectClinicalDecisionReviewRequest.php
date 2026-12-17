<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDecisionSupport\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class RejectClinicalDecisionReviewRequest extends FormRequest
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
            'decisionReason' => ['required', 'string', 'max:2000'],
        ];
    }
}
