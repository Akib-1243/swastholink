<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Resources;

use App\Modules\HealthcareOperations\BloodServices\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BloodRequest
 */
final class BloodRequestResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var BloodRequest $bloodRequest */
        $bloodRequest = $this->resource;

        return [
            'id' => $bloodRequest->id,
            'version' => $bloodRequest->version,
            'patientId' => $bloodRequest->patient_id,
            'workspaceId' => $bloodRequest->workspace_id,
            'encounterId' => $bloodRequest->encounter_id,
            'stayId' => $bloodRequest->stay_id,
            'requestedBy' => $bloodRequest->requested_by,
            'component' => $bloodRequest->component,
            'bloodGroup' => $bloodRequest->blood_group,
            'rh' => $bloodRequest->rh,
            'unitsNeeded' => $bloodRequest->units_needed,
            'neededAt' => $bloodRequest->needed_at?->toIso8601ZuluString(),
            'urgency' => $bloodRequest->urgency,
            'status' => $bloodRequest->status->value,
            'createdAt' => $bloodRequest->created_at?->toIso8601ZuluString(),
        ];
    }
}
