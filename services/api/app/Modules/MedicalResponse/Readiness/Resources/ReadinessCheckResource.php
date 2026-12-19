<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Readiness\Resources;

use App\Modules\MedicalResponse\Readiness\Models\ReadinessCheck;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A readiness check as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ReadinessCheck
 */
final class ReadinessCheckResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ReadinessCheck $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'vehicleId' => $record->vehicle_id,
            'checkedBy' => $record->checked_by,
            'checklist' => $record->checklist,
            'outcome' => $record->outcome,
            'checkedAt' => $record->checked_at?->toIso8601ZuluString(),
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
