<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a blood unit may be in.
 *
 * A unit begins in quarantine, because it has not been screened yet. Once it
 * has passed screening it is available, then it is reserved for a request,
 * issued to that request, and transfused. A unit that is no longer usable is
 * discarded, and one that has passed its date is expired.
 */
enum BloodUnitStatus: string implements StepStatus
{
    case Quarantine = 'quarantine';
    case Available = 'available';
    case Reserved = 'reserved';
    case Issued = 'issued';
    case Transfused = 'transfused';
    case Discarded = 'discarded';
    case Expired = 'expired';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Quarantine => [self::Available, self::Discarded, self::Expired],
            self::Available => [self::Reserved, self::Discarded, self::Expired],
            self::Reserved => [self::Issued, self::Available, self::Discarded, self::Expired],
            self::Issued => [self::Transfused, self::Available, self::Discarded, self::Expired],
            self::Transfused, self::Discarded, self::Expired => [],
        }, true);
    }
}
