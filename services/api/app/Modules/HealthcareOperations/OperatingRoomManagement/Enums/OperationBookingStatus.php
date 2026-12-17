<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states an operation booking may be in.
 *
 * A booking is requested, confirmed once the room and the team are ready, and
 * then performed. A booking that will not happen is cancelled.
 */
enum OperationBookingStatus: string implements StepStatus
{
    case Requested = 'requested';
    case Confirmed = 'confirmed';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Requested => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::InProgress, self::Cancelled],
            self::InProgress => [self::Completed],
            self::Completed, self::Cancelled => [],
        }, true);
    }
}
