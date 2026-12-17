<?php

declare(strict_types=1);

namespace App\Modules\Governance\Complaints\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a complaint may be in.
 *
 * A complaint is received when it arrives, in review while it is looked at,
 * answered when the person who made it has been told what was done, and closed
 * when the matter is settled.
 */
enum ComplaintStatus: string implements StepStatus
{
    case Received = 'received';
    case InReview = 'in_review';
    case Answered = 'answered';
    case Closed = 'closed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Received => [self::InReview],
            self::InReview => [self::Answered],
            self::Answered => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
