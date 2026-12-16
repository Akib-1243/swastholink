<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\HomeCare\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum HomeCarePlanStatus: string implements CareStatus
{
    case Draft = 'draft';
    case Active = 'active';
    case Ended = 'ended';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Active, self::Ended],
            self::Active => [self::Ended],
            self::Ended => [],
        }, true);
    }
}
