<?php

declare(strict_types=1);

namespace App\Modules\Analytics\BusinessAnalytics\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** One workspace's business summary, as BusinessAnalyticsQuery builds it. */
final class BusinessAnalyticsResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return (array) $this->resource;
    }
}
