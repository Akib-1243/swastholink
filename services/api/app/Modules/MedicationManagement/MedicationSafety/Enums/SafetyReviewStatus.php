<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationSafety\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum SafetyReviewStatus: string implements CareStatus
{
    case Open = 'open';
    case Accepted = 'accepted';
    case Overridden = 'overridden';

    public function canBecome(CareStatus $next): bool
    {
        return $this === self::Open && $next !== self::Open;
    }
}
