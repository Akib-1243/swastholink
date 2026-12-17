<?php

declare(strict_types=1);

namespace App\Modules\Governance\QualityManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a quality event may be in.
 *
 * An event is open when it is reported, in review while it is looked at, and
 * closed when the work it caused is done.
 */
enum QualityEventStatus: string implements StepStatus
{
    case Open = 'open';
    case InReview = 'in_review';
    case Closed = 'closed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::InReview],
            self::InReview => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
