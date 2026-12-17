<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareDirectory\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Public details only. `kind` tells which module holds the full record with this id. */
final class HealthcareDirectoryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var \stdClass $entry */
        $entry = $this->resource;

        return [
            'id' => $entry->id,
            'kind' => $entry->kind,
            'type' => $entry->type,
            'name' => $entry->name,
            'slug' => $entry->slug,
            'district' => $entry->district,
        ];
    }
}
