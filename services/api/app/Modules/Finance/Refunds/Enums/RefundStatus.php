<?php

declare(strict_types=1);

namespace App\Modules\Finance\Refunds\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a refund. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum RefundStatus: string implements StepStatus
{
    case Requested = 'requested';
    case Approved = 'approved';
    case Declined = 'declined';
    case Processing = 'processing';
    case Succeeded = 'succeeded';
    case Failed = 'failed';

    /** The steps a record may still be in. */
    public const OPEN = [self::Requested, self::Approved, self::Processing];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Requested => [self::Approved, self::Declined],
            self::Approved => [self::Processing, self::Succeeded, self::Declined],
            self::Declined => [],
            self::Processing => [self::Succeeded, self::Failed, self::Declined],
            self::Succeeded => [],
            self::Failed => [],
        }, true);
    }
}
