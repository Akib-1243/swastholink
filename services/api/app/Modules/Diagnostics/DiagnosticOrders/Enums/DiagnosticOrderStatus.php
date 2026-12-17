<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum DiagnosticOrderStatus: string implements CareStatus
{
    case Ordered = 'ordered';
    case Reported = 'reported';
    case Cancelled = 'cancelled';

    public function canBecome(CareStatus $next): bool
    {
        return $this === self::Ordered && $next !== self::Ordered;
    }
}
