<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a job opening. The values are the ones the table allows; the moves
 * follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum JobOpeningPublicationStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Published = 'published';
    case Closed = 'closed';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft, self::Published];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Published, self::Closed],
            self::Published => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
