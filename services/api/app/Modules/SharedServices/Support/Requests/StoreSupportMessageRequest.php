<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreSupportMessageRequest extends FormRequest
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
            'body' => ['required', 'string', 'max:4000'],
            'internal' => ['sometimes', 'boolean'],
        ];
    }
}
