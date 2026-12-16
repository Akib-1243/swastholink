<?php

declare(strict_types=1);

namespace App\Modules\Clinical\CarePlans\Enums;

enum CarePlanStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case OnHold = 'on_hold';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /** Completed and cancelled plans are over; a new plan follows them. */
    public function canBecome(self $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Active, self::Cancelled],
            self::Active => [self::OnHold, self::Completed, self::Cancelled],
            self::OnHold => [self::Active, self::Cancelled],
            self::Completed, self::Cancelled => [],
        }, true);
    }
}
