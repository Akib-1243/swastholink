<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a blood crossmatch may be in.
 *
 * A crossmatch is tested, then reserved for a request, then issued, and
 * finally transfused. A unit that is no longer wanted is returned.
 */
enum BloodCrossmatchStatus: string implements StepStatus
{
    case Tested = 'tested';
    case Reserved = 'reserved';
    case Issued = 'issued';
    case Transfused = 'transfused';
    case Returned = 'returned';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Tested => [self::Reserved, self::Issued, self::Returned],
            self::Reserved => [self::Issued, self::Returned],
            self::Issued => [self::Transfused, self::Returned],
            self::Transfused, self::Returned => [],
        }, true);
    }
}
