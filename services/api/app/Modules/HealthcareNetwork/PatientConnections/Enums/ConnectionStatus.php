<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientConnections\Enums;

enum ConnectionStatus: string
{
    case Requested = 'requested';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Ended = 'ended';

    /** Rejected and ended are final; connecting again needs a new request. */
    public function canBecome(self $next): bool
    {
        return match ($this) {
            self::Requested => $next !== self::Requested,
            self::Accepted => $next === self::Ended,
            self::Rejected, self::Ended => false,
        };
    }
}
