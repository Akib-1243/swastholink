<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Workflow\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a workflow instance. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum WorkflowInstanceStatus: string implements StepStatus
{
    case Running = 'running';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Running];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Running => [self::Completed, self::Cancelled],
            self::Completed => [],
            self::Cancelled => [],
        }, true);
    }
}
