<?php

declare(strict_types=1);

namespace App\Modules\Governance\RiskManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a risk may be in.
 *
 * A risk is open when it is registered. It is accepted when the workspace
 * agrees it is a real risk, reduced when the treatment has brought it down,
 * and closed when it no longer stands.
 */
enum RiskRegisterStatus: string implements StepStatus
{
    case Open = 'open';
    case Accepted = 'accepted';
    case Reduced = 'reduced';
    case Closed = 'closed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::Accepted, self::Reduced, self::Closed],
            self::Accepted => [self::Reduced, self::Closed],
            self::Reduced => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
