<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\DischargeManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body that creates a discharge summary. Who may create it is decided by the action, from what the body points at. */
final class StoreDischargeSummaryRequest extends FormRequest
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
            'stayId' => ['required', 'uuid', Rule::exists('inpatient_stays', 'id')],
            'summary' => ['required', 'string', 'max:20000'],
            'followUpText' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ];
    }
}
