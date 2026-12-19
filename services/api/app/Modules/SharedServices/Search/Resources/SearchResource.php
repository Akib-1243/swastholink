<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Search\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** One search hit: what it is and where its public page is. */
final class SearchResource extends JsonResource
{
    /**
     * @return array{id: string, kind: string, name: string, slug: string|null}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'kind' => $this->resource->kind,
            'name' => $this->resource->name,
            'slug' => $this->resource->slug,
        ];
    }
}
