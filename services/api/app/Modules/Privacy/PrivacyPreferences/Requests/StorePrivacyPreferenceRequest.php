<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Requests;

use App\Modules\Privacy\PrivacyPreferences\Enums\PrivacyPreferenceKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The body for creating a privacy preference.
 *
 * `userId` is accepted only to be compared with the signed-in account. The
 * stored owner is always the session user, never the browser.
 */
final class StorePrivacyPreferenceRequest extends FormRequest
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
            'userId' => ['sometimes', 'nullable', 'integer'],
            'preferenceKey' => ['required', 'string', Rule::enum(PrivacyPreferenceKey::class)],
            'enabled' => ['sometimes', 'boolean'],
        ];
    }
}
