<?php

declare(strict_types=1);

namespace App\Modules\Governance\RiskManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A new risk on the register. */
final class StoreRiskRegisterRequest extends FormRequest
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
            // A risk with no workspace is a platform risk.
            'workspaceId' => ['sometimes', 'nullable', 'uuid', Rule::exists('workspaces', 'id')],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:10000'],
            'likelihood' => ['required', 'integer', 'between:1,5'],
            'impact' => ['required', 'integer', 'between:1,5'],
            'ownerId' => ['required', 'uuid', Rule::exists('users', 'id')],
            'treatment' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'reviewOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
