<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Imaging\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum ImagingStudyStatus: string implements CareStatus
{
    case Scheduled = 'scheduled';
    case Available = 'available';
    case Reported = 'reported';
    case Cancelled = 'cancelled';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Scheduled => [self::Available, self::Cancelled],
            self::Available => [self::Reported, self::Cancelled],
            self::Reported, self::Cancelled => [],
        }, true);
    }
}
