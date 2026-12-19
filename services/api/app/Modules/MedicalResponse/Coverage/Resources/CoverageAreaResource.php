<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Coverage\Resources;

use App\Modules\MedicalResponse\Coverage\Models\CoverageArea;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A coverage area as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin CoverageArea
 */
final class CoverageAreaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var CoverageArea $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'areaId' => $record->area_id,
            'hoursText' => $record->hours_text,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
