<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\DischargeManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** The correction of a discharge summary that is still a draft. */
final class UpdateDischargeSummaryRequest extends FormRequest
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
            'summary' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'followUpText' => ['sometimes', 'nullable', 'string', 'max:10000'],
        ];
    }
}
