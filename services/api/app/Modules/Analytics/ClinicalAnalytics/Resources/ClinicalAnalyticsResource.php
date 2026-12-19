<?php

declare(strict_types=1);

namespace App\Modules\Analytics\ClinicalAnalytics\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** One workspace's clinical summary, as ClinicalAnalyticsQuery builds it. */
final class ClinicalAnalyticsResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return (array) $this->resource;
    }
}
