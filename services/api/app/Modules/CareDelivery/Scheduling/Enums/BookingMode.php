<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Enums;

/**
 * What happens when a patient takes a slot.
 *
 * `automatic` confirms the appointment at once. `approval` leaves it requested
 * until the professional confirms it.
 */
enum BookingMode: string
{
    case Automatic = 'automatic';
    case Approval = 'approval';
}
