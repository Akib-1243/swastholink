<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Enums;

use App\Shared\Contracts\StepStatus;

/** `waiting` is for the answer of the requester. */
enum TicketStatus: string implements StepStatus
{
    case Open = 'open';
    case Waiting = 'waiting';
    case Escalated = 'escalated';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open, self::Waiting => [self::Escalated, self::Resolved, self::Closed],
            self::Escalated => [self::Resolved, self::Closed],
            self::Resolved => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
