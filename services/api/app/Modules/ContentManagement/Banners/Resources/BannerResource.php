<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Banners\Resources;

use App\Modules\ContentManagement\Banners\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A banner as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Banner
 */
final class BannerResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Banner $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'title' => $record->title,
            'mediaId' => $record->media_id,
            'destinationPath' => $record->destination_path,
            'startsAt' => $record->starts_at?->toIso8601ZuluString(),
            'endsAt' => $record->ends_at?->toIso8601ZuluString(),
            'position' => $record->position,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
