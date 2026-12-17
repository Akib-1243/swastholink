<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Caregivers\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum CaregiverAssignmentStatus: string implements CareStatus
{
    case Active = 'active';
    case Ended = 'ended';

    public function canBecome(CareStatus $next): bool
    {
        return $this === self::Active && $next === self::Ended;
    }
}
