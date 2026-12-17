<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a blood request may be in.
 *
 * A request is made, units are matched to it, then issued, and the request is
 * completed when the transfusion is done. A request that is no longer wanted
 * is cancelled.
 */
enum BloodRequestStatus: string implements StepStatus
{
    case Requested = 'requested';
    case Matched = 'matched';
    case Issued = 'issued';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Requested => [self::Matched, self::Cancelled],
            self::Matched => [self::Issued, self::Cancelled],
            self::Issued => [self::Completed, self::Cancelled],
            self::Completed, self::Cancelled => [],
        }, true);
    }
}
