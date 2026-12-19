<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseAssignments\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a response assignment. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ResponseAssignmentStatus: string implements StepStatus
{
    case Assigned = 'assigned';
    case Accepted = 'accepted';
    case Declined = 'declined';
    case Released = 'released';

    /** The steps a record may still be in. */
    public const OPEN = [self::Assigned, self::Accepted];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Assigned => [self::Accepted, self::Declined, self::Released],
            self::Accepted => [self::Declined, self::Released],
            self::Declined => [],
            self::Released => [],
        }, true);
    }
}
