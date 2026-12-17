<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states an operating room may be in.
 *
 * A room is active while it takes operations, in maintenance while it is being
 * fixed, and closed when it is no longer used.
 */
enum OperatingRoomStatus: string implements StepStatus
{
    case Active = 'active';
    case Maintenance = 'maintenance';
    case Closed = 'closed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Active, self::Maintenance => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
