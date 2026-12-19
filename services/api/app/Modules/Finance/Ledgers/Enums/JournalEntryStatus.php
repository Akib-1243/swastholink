<?php

declare(strict_types=1);

namespace App\Modules\Finance\Ledgers\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a journal entries moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum JournalEntryStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Posted = 'posted';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Posted],
            self::Posted => [],
        }, true);
    }
}
