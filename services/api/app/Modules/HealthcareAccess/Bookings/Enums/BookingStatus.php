<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Bookings\Enums;

/**
 * The states a booking may be in.
 *
 * A booking starts as `requested` and ends as `completed`, `cancelled` or a
 * `no_show`. The older `pending` state is kept so that rows written before the
 * lifecycle was widened still read back.
 */
enum BookingStatus: string
{
    case Requested = 'requested';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case NoShow = 'no_show';
    /** The state the table used before the lifecycle was widened. */
    case LegacyPending = 'pending';

    /** The states a booking may be changed to. */
    public function isOpen(): bool
    {
        return in_array($this, [self::Requested, self::LegacyPending, self::Confirmed], true);
    }

    /** The state a fresh booking starts in. */
    public function isTerminal(): bool
    {
        return ! $this->isOpen();
    }
}
