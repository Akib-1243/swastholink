<?php

declare(strict_types=1);

namespace App\Modules\Finance\Estimates\Resources;

use App\Modules\Finance\Estimates\Models\Estimate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A estimate as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Estimate
 */
final class EstimateResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Estimate $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'patientId' => $record->patient_id,
            'workspaceId' => $record->workspace_id,
            'estimateNumber' => $record->estimate_number,
            'currency' => $record->currency,
            'totalMinor' => $record->total_minor,
            'expiresAt' => $record->expires_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'createdBy' => $record->created_by,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
