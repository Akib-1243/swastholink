<?php

declare(strict_types=1);

namespace App\Modules\Finance\Reimbursements\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a reimbursement. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ReimbursementStatus: string implements StepStatus
{
    case Expected = 'expected';
    case Received = 'received';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Expected];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Expected => [self::Received, self::Cancelled],
            self::Received => [],
            self::Cancelled => [],
        }, true);
    }
}
