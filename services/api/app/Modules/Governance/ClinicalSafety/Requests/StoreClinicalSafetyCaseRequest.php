<?php

declare(strict_types=1);

namespace App\Modules\Governance\ClinicalSafety\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreClinicalSafetyCaseRequest extends FormRequest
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
            'workspaceId' => ['required', 'uuid'],
            'title' => ['required', 'string', 'max:200'],
            'hazard' => ['required', 'string', 'max:10000'],
            'mitigation' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'recordId' => ['sometimes', 'nullable', 'uuid'],
        ];
    }
}
