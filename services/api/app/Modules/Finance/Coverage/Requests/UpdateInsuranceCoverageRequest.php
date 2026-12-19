<?php

declare(strict_types=1);

namespace App\Modules\Finance\Coverage\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a insurance coverage that may be changed. Its workspace never changes. */
final class UpdateInsuranceCoverageRequest extends FormRequest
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
            'patientId' => ['sometimes', 'uuid', Rule::exists('patients', 'id')],
            'insurerId' => ['sometimes', 'uuid', Rule::exists('insurers', 'id')],
            'planName' => ['sometimes', 'nullable', 'string', 'max:200'],
            'memberReference' => ['sometimes', 'string', 'max:20000'],
            'validFrom' => ['sometimes', 'date_format:Y-m-d'],
            'validUntil' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
