<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\TransferManagement\Resources;

use App\Modules\HealthcareOperations\TransferManagement\Models\PatientTransfer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PatientTransfer
 */
final class PatientTransferResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var PatientTransfer $transfer */
        $transfer = $this->resource;

        return [
            'id' => $transfer->id,
            'version' => $transfer->version,
            'stayId' => $transfer->stay_id,
            'fromWardId' => $transfer->from_ward_id,
            'toWardId' => $transfer->to_ward_id,
            'toBedId' => $transfer->to_bed_id,
            'requestedBy' => $transfer->requested_by,
            'acceptedBy' => $transfer->accepted_by,
            'transferredAt' => $transfer->transferred_at?->toIso8601ZuluString(),
            'reason' => $transfer->reason,
            'status' => $transfer->status->value,
            'createdAt' => $transfer->created_at?->toIso8601ZuluString(),
        ];
    }
}
