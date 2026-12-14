<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateRoleRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'scope' => ['sometimes', 'required', Rule::in(['platform', 'workspace'])],
            'capabilities' => ['sometimes', 'array'],
            'capabilities.*' => ['required', 'string', 'max:100'],
        ];
    }
}
