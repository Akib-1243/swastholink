<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\TransferManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a patient transfer may be in.
 *
 * A transfer is requested, then accepted by the ward receiving the patient.
 * Once the patient has moved it is completed. A transfer that will not happen
 * is declined or cancelled.
 */
enum PatientTransferStatus: string implements StepStatus
{
    case Requested = 'requested';
    case Accepted = 'accepted';
    case Completed = 'completed';
    case Declined = 'declined';
    case Cancelled = 'cancelled';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Requested => [self::Accepted, self::Declined, self::Cancelled],
            self::Accepted => [self::Completed, self::Cancelled],
            self::Completed, self::Declined, self::Cancelled => [],
        }, true);
    }
}
