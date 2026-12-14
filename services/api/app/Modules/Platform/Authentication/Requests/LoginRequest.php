<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Requests;

use App\Rules\PasswordBytes;
use Illuminate\Foundation\Http\FormRequest;

final class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string|PasswordBytes>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:254'],
            'password' => ['required', 'string', new PasswordBytes],
        ];
    }
}
