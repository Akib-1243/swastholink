<?php

declare(strict_types=1);

namespace App\Modules\Governance\IncidentManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states an incident may be in.
 *
 * An incident is open when it is reported, contained when the harm has been
 * stopped, and closed when the matter has been settled.
 */
enum IncidentStatus: string implements StepStatus
{
    case Open = 'open';
    case Contained = 'contained';
    case Closed = 'closed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::Contained],
            self::Contained => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
