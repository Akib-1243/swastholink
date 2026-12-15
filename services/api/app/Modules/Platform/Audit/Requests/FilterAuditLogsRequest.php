<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Requests;

use App\Modules\Platform\Audit\Enums\AuditAction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class FilterAuditLogsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** A misspelled filter must fail, not silently return unfiltered events. */
    protected function prepareForValidation(): void
    {
        abort_if(array_diff_key($this->query(), $this->rules()) !== [], 422);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'workspaceId' => 'sometimes|uuid',
            'action' => ['sometimes', Rule::enum(AuditAction::class)],
            'outcome' => 'sometimes|in:success,denied,ignored,failure',
            'page' => 'sometimes|integer|min:1|max:10000',
            'perPage' => 'sometimes|integer|min:1|max:50',
            'from' => 'sometimes|date_format:Y-m-d',
            'to' => 'sometimes|date_format:Y-m-d',
        ];
    }
}
