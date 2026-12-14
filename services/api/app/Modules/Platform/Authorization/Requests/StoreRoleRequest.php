<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreRoleRequest extends FormRequest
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
            'code' => ['required', 'string', 'max:64', 'regex:/^[a-z][a-z0-9_]*$/'],
            'name' => ['required', 'string', 'max:120'],
            'scope' => ['required', Rule::in(['platform', 'workspace'])],
            'capabilities' => ['present', 'array'],
            'capabilities.*' => ['required', 'string', 'max:100'],
        ];
    }
}
