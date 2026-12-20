<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Resources;

use App\Modules\ContentManagement\Pages\Models\ContentPage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** A published content page without staff fields. */
final class PublicContentPageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ContentPage $page */
        $page = $this->resource;

        return [
            'slug' => $page->slug,
            'pageType' => $page->page_type,
            'language' => $page->language,
            'title' => $page->title,
            'body' => $page->body,
            'position' => $page->position,
            'updatedAt' => $page->updated_at?->toIso8601String(),
        ];
    }
}
