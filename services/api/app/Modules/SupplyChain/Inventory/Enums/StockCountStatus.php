<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Enums;

use App\Shared\Contracts\StepStatus;

enum StockCountStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Approved = 'approved';
    case Cancelled = 'cancelled';

    public const array OPEN = [self::Draft, self::Submitted];

    public function canBecome(StepStatus $next): bool
    {
        return match ($this) {
            self::Draft => $next === self::Submitted || $next === self::Cancelled,
            self::Submitted => $next === self::Approved || $next === self::Cancelled,
            self::Approved, self::Cancelled => false,
        };
    }
}
