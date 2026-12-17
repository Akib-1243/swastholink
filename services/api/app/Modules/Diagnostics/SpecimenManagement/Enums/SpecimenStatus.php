<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum SpecimenStatus: string implements CareStatus
{
    case Expected = 'expected';
    case Collected = 'collected';
    case Received = 'received';
    case Rejected = 'rejected';
    case Discarded = 'discarded';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Expected => [self::Collected],
            self::Collected => [self::Received, self::Rejected],
            self::Received => [self::Rejected, self::Discarded],
            self::Rejected => [self::Discarded],
            self::Discarded => [],
        }, true);
    }
}
