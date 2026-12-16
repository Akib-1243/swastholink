<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTasks\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum CareTaskStatus: string implements CareStatus
{
    case Open = 'open';
    case Done = 'done';
    case Cancelled = 'cancelled';

    public function canBecome(CareStatus $next): bool
    {
        return $this === self::Open && $next !== self::Open;
    }
}
