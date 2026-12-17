<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum MonitoringPlanStatus: string implements CareStatus
{
    case Active = 'active';
    case Paused = 'paused';
    case Ended = 'ended';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Active => [self::Paused, self::Ended],
            self::Paused => [self::Active, self::Ended],
            self::Ended => [],
        }, true);
    }
}
