<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDecisionSupport\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The lifecycle states of a clinical decision review.
 *
 * A review starts open and moves once to accepted or rejected.
 */
enum ClinicalDecisionReviewStatus: string implements StepStatus
{
    case Open = 'open';
    case Accepted = 'accepted';
    case Rejected = 'rejected';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::Accepted, self::Rejected],
            self::Accepted, self::Rejected => [],
        }, true);
    }
}
