<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BedManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a bed may be in.
 *
 * A bed's own state says what condition it is in, not who is in it. That comes
 * from an open bed assignment, so the two can never disagree.
 *
 * A bed that is ready is available. After a patient leaves it is cleaned before
 * the next one, and a bed that is being fixed is in maintenance. A bed that is
 * no longer used is closed, and a closed bed stays closed.
 */
enum BedStatus: string implements StepStatus
{
    case Available = 'available';
    case Cleaning = 'cleaning';
    case Maintenance = 'maintenance';
    case Closed = 'closed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Available => [self::Cleaning, self::Maintenance, self::Closed],
            self::Cleaning => [self::Available, self::Maintenance, self::Closed],
            self::Maintenance => [self::Available, self::Closed],
            self::Closed => [],
        }, true);
    }
}
