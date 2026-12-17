<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Resources;

use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperationBooking;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin OperationBooking
 */
final class OperationBookingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var OperationBooking $booking */
        $booking = $this->resource;

        return [
            'id' => $booking->id,
            'version' => $booking->version,
            'roomId' => $booking->room_id,
            'patientId' => $booking->patient_id,
            'stayId' => $booking->stay_id,
            'encounterId' => $booking->encounter_id,
            'leadProfessionalId' => $booking->lead_professional_id,
            'procedureDisplay' => $booking->procedure_display,
            'startsAt' => $booking->starts_at?->toIso8601ZuluString(),
            'endsAt' => $booking->ends_at?->toIso8601ZuluString(),
            'actualStartedAt' => $booking->actual_started_at?->toIso8601ZuluString(),
            'actualEndedAt' => $booking->actual_ended_at?->toIso8601ZuluString(),
            'consentDocumentId' => $booking->consent_document_id,
            'status' => $booking->status->value,
            'createdAt' => $booking->created_at?->toIso8601ZuluString(),
        ];
    }
}
