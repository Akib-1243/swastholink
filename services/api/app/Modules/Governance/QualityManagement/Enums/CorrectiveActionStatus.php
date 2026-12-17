<?php

declare(strict_types=1);

namespace App\Modules\Governance\QualityManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a corrective action may be in.
 *
 * An action is open while it is being done, done once the work is finished,
 * and verified once someone other than its owner has checked the work. An
 * action may also be cancelled, when it turns out not to be needed.
 */
enum CorrectiveActionStatus: string implements StepStatus
{
    case Open = 'open';
    case Done = 'done';
    case Verified = 'verified';
    case Cancelled = 'cancelled';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::Done, self::Cancelled],
            self::Done => [self::Verified],
            self::Verified, self::Cancelled => [],
        }, true);
    }
}
