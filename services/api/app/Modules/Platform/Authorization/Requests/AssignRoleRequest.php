<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class AssignRoleRequest extends FormRequest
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
            'roleCode' => ['required', 'string', 'max:64'],
            // Leaving this out means platform scope, so an explicit null is rejected.
            'workspaceId' => ['sometimes', 'required', 'uuid'],
        ];
    }
}
