<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Coverage\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a coverage area. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum CoverageAreaStatus: string implements StepStatus
{
    case Active = 'active';
    case Paused = 'paused';

    /** The steps a record may still be in. */
    public const OPEN = [self::Active, self::Paused];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Active => [],
            self::Paused => [],
        }, true);
    }
}
