<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Procurement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a procurement cases moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ProcurementCaseStatus: string implements StepStatus
{
    case Open = 'open';
    case Ordered = 'ordered';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Open, self::Ordered];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::Cancelled],
            self::Ordered => [self::Completed, self::Cancelled],
            self::Completed => [],
            self::Cancelled => [],
        }, true);
    }
}
