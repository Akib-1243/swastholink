<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Requests;

use App\Rules\PasswordBytes;
use Illuminate\Foundation\Http\FormRequest;

final class ConfirmPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string|PasswordBytes>>
     */
    public function rules(): array
    {
        return [
            'password' => ['required', 'string', new PasswordBytes],
        ];
    }
}
