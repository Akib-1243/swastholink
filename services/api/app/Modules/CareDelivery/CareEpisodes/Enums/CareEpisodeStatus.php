<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Enums;

enum CareEpisodeStatus: string implements CareStatus
{
    case Planned = 'planned';
    case Active = 'active';
    case OnHold = 'on_hold';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Planned => [self::Active, self::Cancelled],
            self::Active => [self::OnHold, self::Completed, self::Cancelled],
            self::OnHold => [self::Active, self::Cancelled],
            self::Completed, self::Cancelled => [],
        }, true);
    }
}
