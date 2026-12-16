<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEnrollment\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum CareEnrollmentStatus: string implements CareStatus
{
    case Active = 'active';
    case Completed = 'completed';
    case Withdrawn = 'withdrawn';

    public function canBecome(CareStatus $next): bool
    {
        return $this === self::Active && $next !== self::Active;
    }
}
