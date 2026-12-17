<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\AdmissionManagement\Resources;

use App\Modules\HealthcareOperations\AdmissionManagement\Models\AdmissionRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AdmissionRequest
 */
final class AdmissionRequestResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AdmissionRequest $admission */
        $admission = $this->resource;

        return [
            'id' => $admission->id,
            'version' => $admission->version,
            'patientId' => $admission->patient_id,
            'workspaceId' => $admission->workspace_id,
            'requestedBy' => $admission->requested_by,
            'wardType' => $admission->ward_type,
            'priority' => $admission->priority,
            'reason' => $admission->reason,
            'wantedOn' => $admission->wanted_on?->toIso8601ZuluString(),
            'stayId' => $admission->stay_id,
            'decidedBy' => $admission->decided_by,
            'status' => $admission->status->value,
            'createdAt' => $admission->created_at?->toIso8601ZuluString(),
        ];
    }
}
