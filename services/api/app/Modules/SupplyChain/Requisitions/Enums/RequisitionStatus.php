<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Requisitions\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a requisitions moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum RequisitionStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Approved = 'approved';
    case Declined = 'declined';
    case Ordered = 'ordered';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft, self::Submitted];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Submitted, self::Cancelled],
            self::Submitted => [self::Approved, self::Declined, self::Cancelled],
            self::Approved => [],
            self::Declined => [],
            self::Ordered => [],
            self::Cancelled => [],
        }, true);
    }
}
