<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InstitutionalManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a institutional profile. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum InstitutionalProfileStatus: string implements StepStatus
{
    case Active = 'active';
    case Inactive = 'inactive';

    /** The steps a record may still be in. */
    public const OPEN = [self::Active, self::Inactive];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Active => [],
            self::Inactive => [],
        }, true);
    }
}
