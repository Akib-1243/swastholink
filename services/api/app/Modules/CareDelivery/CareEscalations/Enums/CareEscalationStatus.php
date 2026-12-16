<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEscalations\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum CareEscalationStatus: string implements CareStatus
{
    case Open = 'open';
    case Acknowledged = 'acknowledged';
    case Resolved = 'resolved';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::Acknowledged, self::Resolved],
            self::Acknowledged => [self::Resolved],
            self::Resolved => [],
        }, true);
    }
}
