<?php

declare(strict_types=1);

namespace App\Modules\Finance\Commissions\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a commission. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum CommissionStatus: string implements StepStatus
{
    case Accrued = 'accrued';
    case Settled = 'settled';
    case Reversed = 'reversed';

    /** The steps a record may still be in. */
    public const OPEN = [self::Accrued];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Accrued => [self::Settled, self::Reversed],
            self::Settled => [],
            self::Reversed => [],
        }, true);
    }
}
