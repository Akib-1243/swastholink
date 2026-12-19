<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalHandovers\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a medical handover. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum MedicalHandoverStatus: string implements StepStatus
{
    case Offered = 'offered';
    case Accepted = 'accepted';
    case Refused = 'refused';

    /** The steps a record may still be in. */
    public const OPEN = [self::Offered, self::Accepted];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Offered => [self::Accepted, self::Refused],
            self::Accepted => [self::Refused],
            self::Refused => [],
        }, true);
    }
}
