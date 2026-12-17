<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\PreventiveHealth\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum PreventivePlanStatus: string implements CareStatus
{
    case Due = 'due';
    case Completed = 'completed';
    case Declined = 'declined';
    case Cancelled = 'cancelled';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Due => [self::Completed, self::Declined, self::Cancelled],
            self::Completed, self::Declined, self::Cancelled => [],
        }, true);
    }
}
