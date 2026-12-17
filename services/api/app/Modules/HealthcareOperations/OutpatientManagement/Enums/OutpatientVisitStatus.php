<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OutpatientManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states an outpatient visit may be in.
 *
 * A visit waits for the patient, is then seen, and finishes when the patient
 * leaves. A visit that will not go ahead is cancelled.
 */
enum OutpatientVisitStatus: string implements StepStatus
{
    case Waiting = 'waiting';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Waiting => [self::InProgress, self::Cancelled],
            self::InProgress => [self::Completed, self::Cancelled],
            self::Completed, self::Cancelled => [],
        }, true);
    }
}
