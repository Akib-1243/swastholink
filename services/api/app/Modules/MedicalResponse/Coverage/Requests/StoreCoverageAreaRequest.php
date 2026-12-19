<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Coverage\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a coverage area. */
final class StoreCoverageAreaRequest extends FormRequest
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
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'areaId' => ['required', 'uuid', Rule::exists('administrative_areas', 'id')],
            'hoursText' => ['sometimes', 'nullable', 'string', 'max:120'],
        ];
    }
}
