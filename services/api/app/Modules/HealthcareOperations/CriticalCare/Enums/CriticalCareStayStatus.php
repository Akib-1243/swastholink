<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\CriticalCare\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a critical care stay may be in.
 *
 * A critical care stay is active while the patient is in critical care and
 * ends when the patient leaves it.
 */
enum CriticalCareStayStatus: string implements StepStatus
{
    case Active = 'active';
    case Ended = 'ended';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Active => [self::Ended],
            self::Ended => [],
        }, true);
    }
}
