<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Orders\Enums;

/**
 * The states an access order may be in.
 *
 * An order is a draft while it is being written, then placed, then accepted by
 * the provider, then completed. It may be cancelled while it is still open.
 */
enum AccessOrderStatus: string
{
    case Draft = 'draft';
    case Placed = 'placed';
    case Accepted = 'accepted';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    /** The state the table used before the lifecycle was widened. */
    case LegacyFulfilled = 'fulfilled';

    /** The states an order may be changed to. */
    public function isOpen(): bool
    {
        return in_array($this, [self::Draft, self::Placed, self::Accepted, self::LegacyFulfilled], true);
    }
}
