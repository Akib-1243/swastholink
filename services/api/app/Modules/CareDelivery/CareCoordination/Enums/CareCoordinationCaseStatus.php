<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareCoordination\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum CareCoordinationCaseStatus: string implements CareStatus
{
    case Open = 'open';
    case Closed = 'closed';

    public function canBecome(CareStatus $next): bool
    {
        return $this === self::Open && $next === self::Closed;
    }
}
