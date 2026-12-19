<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Coverage\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a coverage area that may be changed. Its workspace never changes. */
final class UpdateCoverageAreaRequest extends FormRequest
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
            'areaId' => ['sometimes', 'uuid', Rule::exists('administrative_areas', 'id')],
            'hoursText' => ['sometimes', 'nullable', 'string', 'max:120'],
        ];
    }
}
