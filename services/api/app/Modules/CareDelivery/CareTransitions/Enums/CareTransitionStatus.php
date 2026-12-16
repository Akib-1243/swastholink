<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTransitions\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum CareTransitionStatus: string implements CareStatus
{
    case Requested = 'requested';
    case Accepted = 'accepted';
    case Declined = 'declined';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Requested => [self::Accepted, self::Declined, self::Cancelled],
            self::Accepted => [self::Completed, self::Cancelled],
            self::Declined, self::Completed, self::Cancelled => [],
        }, true);
    }
}
