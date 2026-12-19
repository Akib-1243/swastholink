<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\FacilityManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a facility maintenance. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum FacilityMaintenanceStatus: string implements StepStatus
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Done = 'done';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Open, self::InProgress];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [],
            self::InProgress => [],
            self::Done => [],
            self::Cancelled => [],
        }, true);
    }
}
