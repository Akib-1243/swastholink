<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Requests;

use App\Modules\Privacy\PrivacyPreferences\Enums\PreferenceKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StorePrivacyPreferenceRequest extends FormRequest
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
            'preferenceKey' => ['required', Rule::enum(PreferenceKey::class)],
            'enabled' => ['required', 'boolean'],
        ];
    }
}
