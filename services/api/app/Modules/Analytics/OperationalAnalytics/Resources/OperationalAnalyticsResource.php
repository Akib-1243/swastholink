<?php

declare(strict_types=1);

namespace App\Modules\Analytics\OperationalAnalytics\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** One workspace's operational summary, as OperationalAnalyticsQuery builds it. */
final class OperationalAnalyticsResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return (array) $this->resource;
    }
}
