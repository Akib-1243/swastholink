<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Why a review should be looked at. */
final class ReportReviewRequest extends FormRequest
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
            'reasonCode' => ['required', Rule::in(['abuse', 'personal_data', 'false_information', 'spam', 'not_a_visit', 'other'])],
            'details' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
