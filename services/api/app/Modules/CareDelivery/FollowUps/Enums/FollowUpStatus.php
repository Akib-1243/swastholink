<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\FollowUps\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum FollowUpStatus: string implements CareStatus
{
    case Due = 'due';
    case Booked = 'booked';
    case Completed = 'completed';
    case Missed = 'missed';
    case Cancelled = 'cancelled';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Due => [self::Booked, self::Completed, self::Missed, self::Cancelled],
            self::Booked => [self::Completed, self::Missed, self::Cancelled],
            self::Completed, self::Missed, self::Cancelled => [],
        }, true);
    }
}
