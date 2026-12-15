<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class InviteMemberRequest extends FormRequest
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
            'email' => ['required', 'string', 'email', 'max:254'],
            'workspaceId' => ['required', 'uuid'],
        ];
    }
}
