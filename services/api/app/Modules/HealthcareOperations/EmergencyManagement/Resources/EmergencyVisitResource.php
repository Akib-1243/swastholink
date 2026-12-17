<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EmergencyManagement\Resources;

use App\Modules\HealthcareOperations\EmergencyManagement\Models\EmergencyVisit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin EmergencyVisit
 */
final class EmergencyVisitResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var EmergencyVisit $visit */
        $visit = $this->resource;

        return [
            'id' => $visit->id,
            'version' => $visit->version,
            'encounterId' => $visit->encounter_id,
            'departmentId' => $visit->department_id,
            'arrivalMode' => $visit->arrival_mode,
            'triageScale' => $visit->triage_scale,
            'triageLevel' => $visit->triage_level,
            'triagedBy' => $visit->triaged_by,
            'triagedAt' => $visit->triaged_at?->toIso8601ZuluString(),
            'disposition' => $visit->disposition,
            'status' => $visit->status->value,
            'createdAt' => $visit->created_at?->toIso8601ZuluString(),
        ];
    }
}
