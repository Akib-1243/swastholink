<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a settlements moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum SettlementStatus: string implements StepStatus
{
    case Expected = 'expected';
    case Received = 'received';
    case Reconciled = 'reconciled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Expected, self::Received];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Expected => [self::Received],
            self::Received => [self::Reconciled],
            self::Reconciled => [],
        }, true);
    }
}
