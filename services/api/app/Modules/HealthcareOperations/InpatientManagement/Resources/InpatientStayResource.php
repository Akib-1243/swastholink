<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InpatientManagement\Resources;

use App\Modules\HealthcareOperations\InpatientManagement\Models\InpatientStay;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin InpatientStay
 */
final class InpatientStayResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var InpatientStay $stay */
        $stay = $this->resource;

        return [
            'id' => $stay->id,
            'version' => $stay->version,
            'patientId' => $stay->patient_id,
            'workspaceId' => $stay->workspace_id,
            'facilityId' => $stay->facility_id,
            'admissionNumber' => $stay->admission_number,
            'encounterId' => $stay->encounter_id,
            'attendingProfessionalId' => $stay->attending_professional_id,
            'admittedAt' => $stay->admitted_at?->toIso8601ZuluString(),
            'expectedDischargeOn' => $stay->expected_discharge_on?->toIso8601ZuluString(),
            'dischargedAt' => $stay->discharged_at?->toIso8601ZuluString(),
            'dischargeType' => $stay->discharge_type,
            'status' => $stay->status->value,
            'createdAt' => $stay->created_at?->toIso8601ZuluString(),
        ];
    }
}
