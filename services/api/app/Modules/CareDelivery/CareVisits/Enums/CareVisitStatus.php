<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareVisits\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum CareVisitStatus: string implements CareStatus
{
    case Planned = 'planned';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Missed = 'missed';
    case Cancelled = 'cancelled';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Planned => [self::InProgress, self::Missed, self::Cancelled],
            self::InProgress => [self::Completed],
            self::Completed, self::Missed, self::Cancelled => [],
        }, true);
    }
}
