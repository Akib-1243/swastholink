<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum ConsultationStatus: string implements CareStatus
{
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function canBecome(CareStatus $next): bool
    {
        return $this === self::InProgress && $next !== self::InProgress;
    }
}
