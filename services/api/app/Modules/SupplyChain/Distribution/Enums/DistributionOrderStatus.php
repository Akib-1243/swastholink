<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Distribution\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a distribution order. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum DistributionOrderStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Approved = 'approved';
    case Dispatched = 'dispatched';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft, self::Approved, self::Dispatched];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Approved, self::Dispatched, self::Delivered, self::Cancelled],
            self::Approved => [self::Dispatched, self::Delivered, self::Cancelled],
            self::Dispatched => [self::Delivered, self::Cancelled],
            self::Delivered => [],
            self::Cancelled => [],
        }, true);
    }
}
