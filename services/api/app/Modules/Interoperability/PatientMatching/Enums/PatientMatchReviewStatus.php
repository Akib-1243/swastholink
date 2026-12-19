<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a patient match review. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum PatientMatchReviewStatus: string implements StepStatus
{
    case Open = 'open';
    case SamePerson = 'same_person';
    case Different = 'different';
    case CannotDecide = 'cannot_decide';

    /** The steps a record may still be in. */
    public const OPEN = [self::Open];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Open => [self::SamePerson, self::Different, self::CannotDecide],
            self::SamePerson => [],
            self::Different => [],
            // Someone may decide later, once more is known.
            self::CannotDecide => [self::SamePerson, self::Different],
        }, true);
    }
}
