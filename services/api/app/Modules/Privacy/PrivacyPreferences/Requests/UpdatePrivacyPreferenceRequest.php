<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdatePrivacyPreferenceRequest extends FormRequest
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
            'userId' => ['prohibited'],
            'enabled' => ['required', 'boolean'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
