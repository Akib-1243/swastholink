<?php

declare(strict_types=1);

namespace App\Modules\Finance\Coverage\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a insurance coverage. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum InsuranceCoverageStatus: string implements StepStatus
{
    case Unverified = 'unverified';
    case Active = 'active';
    case Ended = 'ended';

    /** The steps a record may still be in. */
    public const OPEN = [self::Unverified, self::Active];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Unverified => [],
            self::Active => [],
            self::Ended => [],
        }, true);
    }
}
