<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Returns\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a stock return. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum StockReturnStatus: string implements StepStatus
{
    case Requested = 'requested';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Completed = 'completed';

    /** The steps a record may still be in. */
    public const OPEN = [self::Requested, self::Accepted];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Requested => [self::Accepted, self::Rejected, self::Completed],
            self::Accepted => [self::Rejected, self::Completed],
            self::Rejected => [],
            self::Completed => [],
        }, true);
    }
}
