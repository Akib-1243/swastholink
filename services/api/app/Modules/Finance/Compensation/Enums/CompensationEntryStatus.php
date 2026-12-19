<?php

declare(strict_types=1);

namespace App\Modules\Finance\Compensation\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a compensation entry. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum CompensationEntryStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Approved = 'approved';
    case Paid = 'paid';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft, self::Approved];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Approved, self::Paid, self::Cancelled],
            self::Approved => [self::Paid, self::Cancelled],
            self::Paid => [],
            self::Cancelled => [],
        }, true);
    }
}
