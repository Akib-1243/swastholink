<?php

declare(strict_types=1);

namespace App\Modules\Governance\Policies\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A new governance policy. */
final class StoreGovernancePolicyRequest extends FormRequest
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
            // A policy with no workspace is a platform policy.
            'workspaceId' => ['sometimes', 'nullable', 'uuid', Rule::exists('workspaces', 'id')],
            'policyKey' => ['required', 'string', 'max:100'],
            'release' => ['required', 'string', 'max:32'],
            'title' => ['required', 'string', 'max:200'],
            'documentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('documents', 'id')],
            'effectiveFrom' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'reviewOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
