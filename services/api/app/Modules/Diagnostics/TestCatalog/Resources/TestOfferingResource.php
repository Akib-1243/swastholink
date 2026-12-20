<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\TestCatalog\Resources;

use App\Modules\Diagnostics\TestCatalog\Models\TestOffering;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin TestOffering
 */
final class TestOfferingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var TestOffering $offering */
        $offering = $this->resource;

        return [
            'id' => $offering->id,
            'workspaceId' => $offering->workspace_id,
            'test' => ['id' => $offering->test_id, 'name' => $offering->test?->name, 'slug' => $offering->test?->slug],
            'facilityId' => $offering->facility_id,
            'turnaroundHours' => $offering->turnaround_hours,
            'preparation' => $offering->preparation_text,
            'homeCollection' => $offering->home_collection,
            'price' => $offering->currentPrice()?->jsonSerialize(),
            'publicationStatus' => $offering->publication_status,
            // Set by platform reviewers; while true the listing is hidden whatever its own status.
            'platformSuspended' => $offering->platform_suspended_at !== null,
            'version' => $offering->version,
        ];
    }
}
