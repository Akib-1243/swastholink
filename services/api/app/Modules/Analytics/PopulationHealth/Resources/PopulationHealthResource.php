<?php

declare(strict_types=1);

namespace App\Modules\Analytics\PopulationHealth\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** One workspace's population summary, as PopulationHealthQuery builds it. */
final class PopulationHealthResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return (array) $this->resource;
    }
}
