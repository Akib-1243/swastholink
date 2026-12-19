<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Resources;

use App\Modules\ContentManagement\Pages\Models\ContentPage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A content page as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ContentPage
 */
final class ContentPageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ContentPage $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'pageType' => $record->page_type,
            'slug' => $record->slug,
            'language' => $record->language,
            'title' => $record->title,
            'body' => $record->body,
            'authorId' => $record->author_id,
            'publicationStatus' => $record->publication_status->value,
            'publishedAt' => $record->published_at?->toIso8601ZuluString(),
            'position' => $record->position,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
