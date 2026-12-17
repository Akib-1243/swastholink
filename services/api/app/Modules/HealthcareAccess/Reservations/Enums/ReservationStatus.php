<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reservations\Enums;

/**
 * The states a reservation may be in.
 *
 * A reservation holds a place for a few minutes while the patient pays. It is
 * then used (a booking took the place) or released (the hold was given up).
 */
enum ReservationStatus: string
{
    case Held = 'held';
    case Used = 'used';
    case Released = 'released';
    case Expired = 'expired';

    /** The states a reservation may be changed to. */
    public function isOpen(): bool
    {
        return $this === self::Held;
    }
}
