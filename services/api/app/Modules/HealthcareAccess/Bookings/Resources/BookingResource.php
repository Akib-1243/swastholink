<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Bookings\Resources;

use App\Modules\HealthcareAccess\Bookings\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Booking
 */
final class BookingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Booking $booking */
        $booking = $this->resource;

        return [
            'id' => $booking->id,
            'version' => $booking->version,
            'patientId' => $booking->patient_id,
            'workspaceId' => $booking->workspace_id,
            'serviceOfferingId' => $booking->service_offering_id,
            'appointmentId' => $booking->appointment_id,
            'status' => $booking->status,
            'patientNote' => $booking->patient_note,
            'createdAt' => $booking->created_at?->toIso8601ZuluString(),
        ];
    }
}
