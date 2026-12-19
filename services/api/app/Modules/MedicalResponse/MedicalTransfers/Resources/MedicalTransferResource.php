<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransfers\Resources;

use App\Modules\MedicalResponse\MedicalTransfers\Models\MedicalTransfer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A medical transfer as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin MedicalTransfer
 */
final class MedicalTransferResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var MedicalTransfer $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'responseId' => $record->response_id,
            'patientId' => $record->patient_id,
            'requestedBy' => $record->requested_by,
            'originFacilityId' => $record->origin_facility_id,
            'destinationFacilityId' => $record->destination_facility_id,
            'stayId' => $record->stay_id,
            'urgency' => $record->urgency,
            'acceptedBy' => $record->accepted_by,
            'acceptedAt' => $record->accepted_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
