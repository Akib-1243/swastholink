<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Resources;

use App\Modules\ContentManagement\Pages\Models\JobOpening;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A job opening as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin JobOpening
 */
final class JobOpeningResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var JobOpening $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'slug' => $record->slug,
            'title' => $record->title,
            'location' => $record->location,
            'body' => $record->body,
            'closesOn' => $record->closes_on?->toDateString(),
            'publicationStatus' => $record->publication_status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
