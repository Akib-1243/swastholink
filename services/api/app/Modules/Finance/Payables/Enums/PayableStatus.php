<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payables\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a payables moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum PayableStatus: string implements StepStatus
{
    case Open = 'open';
    case Approved = 'approved';
    case PartPaid = 'part_paid';
    case Paid = 'paid';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Open, self::Approved, self::PartPaid];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::Approved, self::Cancelled],
            self::Approved => [self::Paid, self::Cancelled],
            self::PartPaid => [self::Paid],
            self::Paid => [],
            self::Cancelled => [],
        }, true);
    }
}
