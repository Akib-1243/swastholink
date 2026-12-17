<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Requests;

use App\Modules\Privacy\PrivacyPreferences\Enums\PrivacyPreferenceKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The body for changing a privacy preference.
 *
 * Only `enabled` may change. The key and the owner are fixed when the
 * preference is created, so they are not editable.
 */
final class UpdatePrivacyPreferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'preferenceKey' => ['sometimes', 'string', Rule::enum(PrivacyPreferenceKey::class)],
            'enabled' => ['sometimes', 'boolean'],
            'expectedVersion' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
