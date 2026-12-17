<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reservations\Resources;

use App\Modules\HealthcareAccess\Reservations\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Reservation
 */
final class ReservationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Reservation $reservation */
        $reservation = $this->resource;

        return [
            'id' => $reservation->id,
            'version' => $reservation->version,
            'availabilityId' => $reservation->availability_id,
            'bookingId' => $reservation->booking_id,
            'quantity' => $reservation->quantity,
            'expiresAt' => $reservation->expires_at?->toIso8601ZuluString(),
            'status' => $reservation->status,
            'createdAt' => $reservation->created_at?->toIso8601ZuluString(),
        ];
    }
}
