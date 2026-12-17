<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BedManagement\Resources;

use App\Modules\HealthcareOperations\BedManagement\Models\Bed;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Bed
 */
final class BedResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Bed $bed */
        $bed = $this->resource;

        return [
            'id' => $bed->id,
            'version' => $bed->version,
            'wardId' => $bed->ward_id,
            'code' => $bed->code,
            'status' => $bed->status->value,
            'createdAt' => $bed->created_at?->toIso8601ZuluString(),
        ];
    }
}
