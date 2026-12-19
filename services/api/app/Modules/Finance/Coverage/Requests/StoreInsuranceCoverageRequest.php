<?php

declare(strict_types=1);

namespace App\Modules\Finance\Coverage\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a insurance coverage. */
final class StoreInsuranceCoverageRequest extends FormRequest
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
            'patientId' => ['required', 'uuid', Rule::exists('patients', 'id')],
            'insurerId' => ['required', 'uuid', Rule::exists('insurers', 'id')],
            'planName' => ['sometimes', 'nullable', 'string', 'max:200'],
            'memberReference' => ['required', 'string', 'max:20000'],
            'validFrom' => ['required', 'date_format:Y-m-d'],
            'validUntil' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
