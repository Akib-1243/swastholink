<?php

declare(strict_types=1);

namespace App\Modules\Finance\Claims\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a claim. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ClaimStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case InReview = 'in_review';
    case Approved = 'approved';
    case PartApproved = 'part_approved';
    case Rejected = 'rejected';
    case Paid = 'paid';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft, self::Submitted, self::InReview, self::Approved, self::PartApproved];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Submitted],
            self::Submitted => [self::InReview],
            self::InReview => [],
            self::Approved => [],
            self::PartApproved => [],
            self::Rejected => [],
            self::Paid => [],
        }, true);
    }
}
