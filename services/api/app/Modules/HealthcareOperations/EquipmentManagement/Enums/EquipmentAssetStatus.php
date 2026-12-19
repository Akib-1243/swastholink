<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EquipmentManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a equipment asset. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum EquipmentAssetStatus: string implements StepStatus
{
    case InUse = 'in_use';
    case Maintenance = 'maintenance';
    case Broken = 'broken';
    case Retired = 'retired';

    /** The steps a record may still be in. */
    public const OPEN = [self::InUse, self::Maintenance, self::Broken];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::InUse => [],
            self::Maintenance => [],
            self::Broken => [],
            self::Retired => [],
        }, true);
    }
}
