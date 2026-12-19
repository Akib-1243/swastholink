<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\FeaturedContent\Resources;

use App\Modules\ContentManagement\FeaturedContent\Models\FeaturedContent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A featured content as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin FeaturedContent
 */
final class FeaturedContentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var FeaturedContent $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'pageId' => $record->page_id,
            'articleId' => $record->article_id,
            'providerProfileId' => $record->provider_profile_id,
            'position' => $record->position,
            'sponsored' => $record->sponsored,
            'startsAt' => $record->starts_at?->toIso8601ZuluString(),
            'endsAt' => $record->ends_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
