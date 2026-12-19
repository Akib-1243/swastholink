<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WorkforceManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a workforce shift. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum WorkforceShiftStatus: string implements StepStatus
{
    case Planned = 'planned';
    case Confirmed = 'confirmed';
    case Worked = 'worked';
    case Absent = 'absent';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Planned, self::Confirmed];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Planned => [],
            self::Confirmed => [],
            self::Worked => [],
            self::Absent => [],
            self::Cancelled => [],
        }, true);
    }
}
