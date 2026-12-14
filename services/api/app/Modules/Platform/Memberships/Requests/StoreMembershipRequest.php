<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreMembershipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'workspaceId' => ['required', 'uuid', 'exists:workspaces,id'],
            'userId' => ['required', 'integer', 'exists:users,id'],
            'roleCode' => ['required', 'string', 'max:64', 'exists:roles,code,scope,workspace'],
        ];
    }
}
