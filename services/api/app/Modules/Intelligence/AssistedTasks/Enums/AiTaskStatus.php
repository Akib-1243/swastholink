<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedTasks\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states an assisted task may be in.
 *
 * A task is proposed by the assistant, accepted by the person who will do it,
 * and done when it is finished. A task that will not be done is rejected.
 */
enum AiTaskStatus: string implements StepStatus
{
    case Proposed = 'proposed';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Done = 'done';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Proposed => [self::Accepted, self::Rejected],
            self::Accepted => [self::Done],
            self::Rejected, self::Done => [],
        }, true);
    }
}
