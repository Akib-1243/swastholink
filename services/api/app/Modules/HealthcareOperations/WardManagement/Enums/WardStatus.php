<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WardManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a ward may be in.
 *
 * A ward is active while it takes patients, and closed when it no longer does.
 */
enum WardStatus: string implements StepStatus
{
    case Active = 'active';
    case Closed = 'closed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Active => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
