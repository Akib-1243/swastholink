<?php

declare(strict_types=1);

namespace App\Modules\Finance\Accounting\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a ledger accounts moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum LedgerAccountStatus: string implements StepStatus
{
    case Active = 'active';
    case Closed = 'closed';

    /** The steps a record may still be in. */
    public const OPEN = [self::Active];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Active => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
