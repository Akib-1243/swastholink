<?php

declare(strict_types=1);

namespace App\Modules\Governance\Compliance\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a compliance assessment. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ComplianceAssessmentStatus: string implements StepStatus
{
    case Planned = 'planned';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    /** The steps a record may still be in. */
    public const OPEN = [self::Planned, self::InProgress];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Planned => [],
            self::InProgress => [],
            self::Completed => [],
        }, true);
    }
}
