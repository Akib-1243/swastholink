<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\FleetManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a fleet vehicle. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum FleetVehicleStatus: string implements StepStatus
{
    case Ready = 'ready';
    case OnTrip = 'on_trip';
    case Maintenance = 'maintenance';
    case Retired = 'retired';

    /** The steps a record may still be in. */
    public const OPEN = [self::Ready, self::OnTrip, self::Maintenance];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Ready => [],
            self::OnTrip => [],
            self::Maintenance => [],
            self::Retired => [],
        }, true);
    }
}
