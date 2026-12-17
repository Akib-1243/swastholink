<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Enums;

use App\Shared\Contracts\StepStatus;

enum ThreadStatus: string implements StepStatus
{
    case Open = 'open';
    case Closed = 'closed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
