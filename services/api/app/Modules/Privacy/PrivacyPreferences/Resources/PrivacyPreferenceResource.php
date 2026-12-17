<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Resources;

use App\Modules\Privacy\PrivacyPreferences\Models\PrivacyPreference;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PrivacyPreference
 */
final class PrivacyPreferenceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var PrivacyPreference $preference */
        $preference = $this->resource;

        return [
            'id' => $preference->id,
            'version' => $preference->version,
            'preferenceKey' => $preference->preference_key,
            'enabled' => (bool) $preference->enabled,
            'createdAt' => $preference->created_at?->toIso8601ZuluString(),
            'updatedAt' => $preference->updated_at?->toIso8601ZuluString(),
        ];
    }
}
