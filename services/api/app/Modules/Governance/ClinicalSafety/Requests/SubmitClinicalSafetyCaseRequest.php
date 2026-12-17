<?php

declare(strict_types=1);

namespace App\Modules\Governance\ClinicalSafety\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SubmitClinicalSafetyCaseRequest extends FormRequest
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
            // Replaces the one written before. Required when there is none.
            'mitigation' => ['sometimes', 'nullable', 'string', 'max:10000'],
        ];
    }
}
