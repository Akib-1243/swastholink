<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Laboratory\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum LaboratoryWorkStatus: string implements CareStatus
{
    case Queued = 'queued';
    case Running = 'running';
    case AwaitingReview = 'awaiting_review';
    case Done = 'done';
    case Cancelled = 'cancelled';

    /** Blocks a second work item for the same test. */
    public const array OPEN = [self::Queued, self::Running, self::AwaitingReview];

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Queued => [self::Running, self::Cancelled],
            self::Running => [self::AwaitingReview, self::Cancelled],
            self::AwaitingReview => [self::Done, self::Cancelled],
            self::Done, self::Cancelled => [],
        }, true);
    }
}
