<?php

declare(strict_types=1);

namespace App\Modules\Governance\Disputes\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a dispute may be in.
 *
 * A dispute is open when it is raised, in review while it is considered,
 * resolved when the claim is upheld and settled, and rejected when the claim
 * does not stand.
 */
enum DisputeStatus: string implements StepStatus
{
    case Open = 'open';
    case InReview = 'in_review';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::InReview],
            self::InReview => [self::Resolved, self::Rejected],
            self::Resolved, self::Rejected => [],
        }, true);
    }
}
