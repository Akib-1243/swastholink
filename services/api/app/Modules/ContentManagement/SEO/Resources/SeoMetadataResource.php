<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\SEO\Resources;

use App\Modules\ContentManagement\SEO\Models\SeoMetadata;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A seo metadata as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin SeoMetadata
 */
final class SeoMetadataResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var SeoMetadata $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'pageId' => $record->page_id,
            'articleId' => $record->article_id,
            'routePath' => $record->route_path,
            'title' => $record->title,
            'description' => $record->description,
            'canonicalPath' => $record->canonical_path,
            'noindex' => $record->noindex,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
