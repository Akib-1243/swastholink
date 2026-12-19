<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Listings\Resources;

use App\Modules\HealthcareAccess\Listings\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A listing as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Listing
 */
final class ListingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Listing $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'serviceOfferingId' => $record->service_offering_id,
            'testOfferingId' => $record->test_offering_id,
            'packageId' => $record->package_id,
            'title' => $record->title,
            'slug' => $record->slug,
            'summary' => $record->summary,
            'publicationStatus' => $record->publication_status->value,
            'publishedAt' => $record->published_at?->toIso8601ZuluString(),
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
