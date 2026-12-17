<?php

declare(strict_types=1);

namespace App\Modules\Governance\Policies\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a governance policy may be in.
 *
 * A policy is written as a draft, approved once, and then retired. A retired
 * policy is kept, because the record of what was in force when matters.
 */
enum GovernancePolicyStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Approved = 'approved';
    case Retired = 'retired';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Approved],
            self::Approved => [self::Retired],
            self::Retired => [],
        }, true);
    }
}
