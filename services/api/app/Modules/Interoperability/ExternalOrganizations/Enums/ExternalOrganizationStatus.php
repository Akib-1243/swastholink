<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalOrganizations\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a external organization. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ExternalOrganizationStatus: string implements StepStatus
{
    case Unmatched = 'unmatched';
    case Matched = 'matched';
    case Rejected = 'rejected';

    /** The steps a record may still be in. */
    public const OPEN = [self::Unmatched, self::Matched];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Unmatched => [],
            self::Matched => [],
            self::Rejected => [],
        }, true);
    }
}
