<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Telehealth\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The lifecycle states of a telehealth session.
 */
enum TelehealthSessionStatus: string implements StepStatus
{
    case Scheduled = 'scheduled';
    case Live = 'live';
    case Ended = 'ended';
    case Failed = 'failed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Scheduled => [self::Live, self::Ended, self::Failed],
            self::Live => [self::Ended, self::Failed],
            self::Ended, self::Failed => [],
        }, true);
    }
}
