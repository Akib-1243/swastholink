<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransportation\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a medical transport trip. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum MedicalTransportTripStatus: string implements StepStatus
{
    case Planned = 'planned';
    case Moving = 'moving';
    case Arrived = 'arrived';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Planned, self::Moving, self::Arrived];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Planned => [self::Moving, self::Arrived, self::Cancelled],
            self::Moving => [self::Arrived, self::Cancelled],
            self::Arrived => [self::Cancelled],
            self::Cancelled => [],
        }, true);
    }
}
