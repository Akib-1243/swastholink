<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Resources;

use App\Modules\HealthcareOperations\BloodServices\Models\BloodUnit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BloodUnit
 */
final class BloodUnitResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var BloodUnit $unit */
        $unit = $this->resource;

        return [
            'id' => $unit->id,
            'version' => $unit->version,
            'workspaceId' => $unit->workspace_id,
            'unitCode' => $unit->unit_code,
            'component' => $unit->component,
            'bloodGroup' => $unit->blood_group,
            'rh' => $unit->rh,
            'collectedAt' => $unit->collected_at?->toIso8601ZuluString(),
            'expiresAt' => $unit->expires_at?->toIso8601ZuluString(),
            'screeningStatus' => $unit->screening_status,
            'status' => $unit->status->value,
            'createdAt' => $unit->created_at?->toIso8601ZuluString(),
        ];
    }
}
