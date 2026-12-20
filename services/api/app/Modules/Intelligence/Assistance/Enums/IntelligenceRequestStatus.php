<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Enums;

/** Where one bounded intelligence request stands. */
enum IntelligenceRequestStatus: string
{
    case Queued = 'queued';
    case Processing = 'processing';
    case Completed = 'completed';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Escalated = 'escalated';

    public function isFinal(): bool
    {
        return in_array($this, [self::Completed, self::Failed, self::Cancelled, self::Escalated], true);
    }
}
