<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\QueueManagement\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a queue ticket may be in.
 *
 * A ticket waits, is called when the patient reaches the front, is then seen,
 * and finishes. A ticket that will not be seen is skipped, and one that is not
 * wanted is cancelled.
 */
enum QueueTicketStatus: string implements StepStatus
{
    case Waiting = 'waiting';
    case Called = 'called';
    case InService = 'in_service';
    case Done = 'done';
    case Skipped = 'skipped';
    case Cancelled = 'cancelled';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Waiting => [self::Called, self::Skipped, self::Cancelled],
            self::Called => [self::InService, self::Skipped, self::Cancelled],
            self::InService => [self::Done, self::Cancelled],
            self::Done, self::Skipped, self::Cancelled => [],
        }, true);
    }
}
