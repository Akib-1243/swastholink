<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\MaternalHealth\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum MaternalEpisodeStatus: string implements CareStatus
{
    case Active = 'active';
    case Completed = 'completed';
    case Ended = 'ended';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Active => [self::Completed, self::Ended],
            self::Completed, self::Ended => [],
        }, true);
    }
}
