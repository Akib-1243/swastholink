<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\DischargeManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a discharge summary may be in.
 *
 * A summary is written as a draft and approved once it is final. An approved
 * summary is not changed again.
 */
enum DischargeSummaryStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Approved = 'approved';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Approved],
            self::Approved => [],
        }, true);
    }
}
