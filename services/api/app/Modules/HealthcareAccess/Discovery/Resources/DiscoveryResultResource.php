<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use stdClass;

/** One search result. `type` and `slug` are what the public page address needs. */
final class DiscoveryResultResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var stdClass $card */
        $card = $this->resource;

        return [
            'id' => $card->id,
            'category' => $card->category,
            'type' => $card->type,
            'slug' => $card->slug,
            'title' => $card->title,
            'description' => $card->description,
        ];
    }
}
