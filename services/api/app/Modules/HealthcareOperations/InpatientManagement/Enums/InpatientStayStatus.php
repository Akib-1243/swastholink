<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InpatientManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states an inpatient stay may be in.
 *
 * A stay begins when the patient is admitted and ends when the patient leaves
 * the hospital. A stay that will not happen is cancelled.
 */
enum InpatientStayStatus: string implements StepStatus
{
    case Admitted = 'admitted';
    case Discharged = 'discharged';
    case Cancelled = 'cancelled';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Admitted => [self::Discharged, self::Cancelled],
            self::Discharged, self::Cancelled => [],
        }, true);
    }
}
