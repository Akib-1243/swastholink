<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Communication\Resources;

use App\Modules\SharedServices\Communication\Models\CommunicationPreference;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class CommunicationPreferenceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var CommunicationPreference $preference */
        $preference = $this->resource;

        return [
            'id' => $preference->id,
            'category' => $preference->category->value,
            'channel' => $preference->channel->value,
            'enabled' => $preference->enabled,
            'updatedAt' => $preference->updated_at?->toIso8601ZuluString(),
        ];
    }
}
