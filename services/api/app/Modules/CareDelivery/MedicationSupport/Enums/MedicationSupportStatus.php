<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\MedicationSupport\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum MedicationSupportStatus: string implements CareStatus
{
    case Due = 'due';
    case Taken = 'taken';
    case Missed = 'missed';
    case Skipped = 'skipped';

    public function canBecome(CareStatus $next): bool
    {
        return $this === self::Due && $next !== self::Due;
    }
}
