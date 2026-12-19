<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransfers\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a medical transfer. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum MedicalTransferStatus: string implements StepStatus
{
    case Requested = 'requested';
    case Accepted = 'accepted';
    case InTransit = 'in_transit';
    case Completed = 'completed';
    case Declined = 'declined';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Requested, self::Accepted, self::InTransit];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Requested => [self::Accepted, self::Declined, self::InTransit, self::Completed, self::Cancelled],
            self::Accepted => [self::Declined, self::InTransit, self::Completed, self::Cancelled],
            self::InTransit => [self::Declined, self::Completed, self::Cancelled],
            self::Completed => [],
            self::Declined => [],
            self::Cancelled => [],
        }, true);
    }
}
