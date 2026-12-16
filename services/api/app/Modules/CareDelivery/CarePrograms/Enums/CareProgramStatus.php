<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CarePrograms\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum CareProgramStatus: string implements CareStatus
{
    case Draft = 'draft';
    case Active = 'active';
    case Closed = 'closed';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Active, self::Closed],
            self::Active => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
