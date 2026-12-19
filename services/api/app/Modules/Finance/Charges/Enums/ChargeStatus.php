<?php

declare(strict_types=1);

namespace App\Modules\Finance\Charges\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a charges moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ChargeStatus: string implements StepStatus
{
    case Open = 'open';
    case Invoiced = 'invoiced';
    case Voided = 'voided';

    /** The steps a record may still be in. */
    public const OPEN = [self::Open];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::Voided],
            self::Invoiced => [],
            self::Voided => [],
        }, true);
    }
}
