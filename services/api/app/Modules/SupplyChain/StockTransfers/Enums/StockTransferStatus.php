<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\StockTransfers\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a stock transfer. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum StockTransferStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Sent = 'sent';
    case Received = 'received';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft, self::Sent];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Sent, self::Received, self::Cancelled],
            self::Sent => [self::Received, self::Cancelled],
            self::Received => [],
            self::Cancelled => [],
        }, true);
    }
}
