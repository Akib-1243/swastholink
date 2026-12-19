<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a financial reconciliations moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum FinancialReconciliationStatus: string implements StepStatus
{
    case Open = 'open';
    case Matched = 'matched';
    case Different = 'different';
    case Closed = 'closed';

    /** The steps a record may still be in. */
    public const OPEN = [self::Matched, self::Different];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [],
            self::Matched => [self::Closed],
            self::Different => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
