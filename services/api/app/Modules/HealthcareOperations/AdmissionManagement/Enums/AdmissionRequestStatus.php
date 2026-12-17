<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\AdmissionManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states an admission request may be in.
 *
 * A request is made, then approved or declined, and once it is approved the
 * patient is admitted. A request that will not go ahead is cancelled.
 */
enum AdmissionRequestStatus: string implements StepStatus
{
    case Requested = 'requested';
    case Approved = 'approved';
    case Declined = 'declined';
    case Admitted = 'admitted';
    case Cancelled = 'cancelled';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Requested => [self::Approved, self::Declined, self::Cancelled],
            self::Approved => [self::Admitted, self::Cancelled],
            self::Declined, self::Admitted, self::Cancelled => [],
        }, true);
    }
}
