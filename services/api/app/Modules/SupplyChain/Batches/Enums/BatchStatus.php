<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Batches\Enums;

use App\Shared\Contracts\StepStatus;

/** Only a recall sets `recalled`. The expiry date decides by itself, so nothing sets `expired` yet. */
enum BatchStatus: string implements StepStatus
{
    case Available = 'available';
    case Quarantine = 'quarantine';
    case Recalled = 'recalled';
    case Expired = 'expired';

    public function canBecome(StepStatus $next): bool
    {
        return match ($this) {
            self::Available => $next === self::Quarantine,
            self::Quarantine => $next === self::Available,
            self::Recalled, self::Expired => false,
        };
    }
}
