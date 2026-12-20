<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Articles\Resources;

use App\Modules\ContentManagement\Articles\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** A published article without staff fields such as author or reviewer ids. */
final class PublicArticleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Article $article */
        $article = $this->resource;
        $version = $article->getAttribute('cover_version');

        return [
            'slug' => $article->slug,
            'category' => $article->category,
            'language' => $article->language,
            'title' => $article->title,
            'summary' => $article->summary,
            'body' => $article->body,
            'publishedAt' => $article->published_at?->toIso8601String(),
            'medicallyReviewed' => $article->medical_reviewer_id !== null && $article->reviewed_on !== null,
            'reviewedOn' => $article->reviewed_on?->toDateString(),
            'specialty' => $article->specialty === null ? null : ['name' => $article->specialty->name, 'slug' => $article->specialty->slug],
            'coverUrl' => $version === null ? null : '/api/v1/media/'.$article->cover_media_id.'?v='.$version,
        ];
    }
}
