<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Receiving\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a receipt. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ReceiptStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Accepted = 'accepted';
    case Rejected = 'rejected';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft, self::Accepted];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Accepted, self::Rejected],
            self::Accepted => [self::Rejected],
            self::Rejected => [],
        }, true);
    }
}
