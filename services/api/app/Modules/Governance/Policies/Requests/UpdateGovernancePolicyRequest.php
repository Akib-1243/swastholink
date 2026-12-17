<?php

declare(strict_types=1);

namespace App\Modules\Governance\Policies\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * A change to a policy that is still a draft.
 *
 * Only a draft may be edited. Once a policy is approved, the only change left
 * is to retire it, so that what was in force is never rewritten.
 */
final class UpdateGovernancePolicyRequest extends FormRequest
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
            'title' => ['sometimes', 'string', 'max:200'],
            'documentId' => ['sometimes', 'nullable', 'uuid'],
            'effectiveFrom' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'reviewOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
