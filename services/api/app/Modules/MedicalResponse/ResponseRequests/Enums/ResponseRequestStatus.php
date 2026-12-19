<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseRequests\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a response request. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ResponseRequestStatus: string implements StepStatus
{
    case Submitted = 'submitted';
    case Accepted = 'accepted';
    case Dispatched = 'dispatched';
    case Completed = 'completed';
    case Declined = 'declined';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Submitted, self::Accepted, self::Dispatched];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Submitted => [self::Cancelled, self::Accepted, self::Declined],
            self::Accepted => [self::Cancelled, self::Declined],
            self::Dispatched => [self::Cancelled, self::Declined],
            self::Completed => [],
            self::Declined => [],
            self::Cancelled => [],
        }, true);
    }
}
