<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Articles\Resources;

use App\Modules\ContentManagement\Articles\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A article as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Article
 */
final class ArticleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Article $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'category' => $record->category,
            'slug' => $record->slug,
            'language' => $record->language,
            'title' => $record->title,
            'summary' => $record->summary,
            'body' => $record->body,
            'authorId' => $record->author_id,
            'medicalReviewerId' => $record->medical_reviewer_id,
            'reviewedOn' => $record->reviewed_on?->toDateString(),
            'publicationStatus' => $record->publication_status->value,
            'publishedAt' => $record->published_at?->toIso8601ZuluString(),
            'specialtyId' => $record->specialty_id,
            'coverMediaId' => $record->cover_media_id,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
