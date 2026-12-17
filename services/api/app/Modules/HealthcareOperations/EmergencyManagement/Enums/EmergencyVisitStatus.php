<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EmergencyManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states an emergency visit may be in.
 *
 * A patient waits to be seen, is then treated, and the visit completes when
 * the patient leaves or is admitted.
 */
enum EmergencyVisitStatus: string implements StepStatus
{
    case Waiting = 'waiting';
    case InTreatment = 'in_treatment';
    case Completed = 'completed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Waiting => [self::InTreatment],
            self::InTreatment => [self::Completed],
            self::Completed => [],
        }, true);
    }
}
