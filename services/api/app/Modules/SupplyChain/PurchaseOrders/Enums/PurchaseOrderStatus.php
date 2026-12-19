<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a purchase orders moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum PurchaseOrderStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Approved = 'approved';
    case Sent = 'sent';
    case PartReceived = 'part_received';
    case Received = 'received';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft, self::Approved, self::Sent];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Approved, self::Cancelled],
            self::Approved => [self::Sent, self::Cancelled],
            self::Sent => [self::Cancelled],
            self::PartReceived => [],
            self::Received => [],
            self::Cancelled => [],
        }, true);
    }
}
