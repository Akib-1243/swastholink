<?php

declare(strict_types=1);

namespace App\Modules\Finance\Estimates\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a estimates moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum EstimateStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Sent = 'sent';
    case Accepted = 'accepted';
    case Declined = 'declined';
    case Expired = 'expired';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft, self::Sent];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Sent],
            self::Sent => [self::Accepted, self::Declined],
            self::Accepted => [],
            self::Declined => [],
            self::Expired => [],
        }, true);
    }
}
