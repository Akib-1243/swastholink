<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Requests;

use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GrantTemporaryAccessRequest extends FormRequest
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
            'userId' => ['required', 'uuid', 'exists:users,id'],
            'capabilityCode' => ['required', 'string', 'max:100'],
            'reasonCode' => ['required', Rule::in(AuditService::GOVERNANCE)],
            // At most seven days; longer needs call for a role.
            'durationHours' => ['required', 'integer', 'min:1', 'max:168'],
        ];
    }
}
