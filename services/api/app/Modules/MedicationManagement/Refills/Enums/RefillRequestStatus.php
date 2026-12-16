<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Refills\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum RefillRequestStatus: string implements CareStatus
{
    case Requested = 'requested';
    case Approved = 'approved';
    case Declined = 'declined';
    case Dispensed = 'dispensed';
    case Cancelled = 'cancelled';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Requested => [self::Approved, self::Declined, self::Cancelled],
            self::Approved => [self::Dispensed, self::Cancelled],
            self::Declined, self::Dispensed, self::Cancelled => [],
        }, true);
    }
}
