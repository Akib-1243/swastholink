<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class HandleContactMessageRequest extends FormRequest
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
            'status' => ['required', Rule::in(['handled', 'spam'])],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
