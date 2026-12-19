<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Responders\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a responder. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ResponderStatus: string implements StepStatus
{
    case Available = 'available';
    case OnDuty = 'on_duty';
    case OffDuty = 'off_duty';
    case Suspended = 'suspended';

    /** The steps a record may still be in. */
    public const OPEN = [self::Available, self::OnDuty, self::OffDuty, self::Suspended];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Available => [],
            self::OnDuty => [],
            self::OffDuty => [],
            self::Suspended => [],
        }, true);
    }
}
