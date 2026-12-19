<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Promotions\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a promotion. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum PromotionStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Active = 'active';
    case Paused = 'paused';
    case Ended = 'ended';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft, self::Active, self::Paused];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [],
            self::Active => [],
            self::Paused => [],
            self::Ended => [],
        }, true);
    }
}
