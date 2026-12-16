<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Rehabilitation\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum RehabilitationSessionStatus: string implements CareStatus
{
    case Planned = 'planned';
    case Completed = 'completed';
    case Missed = 'missed';
    case Cancelled = 'cancelled';

    public function canBecome(CareStatus $next): bool
    {
        return $this === self::Planned && $next !== self::Planned;
    }
}
