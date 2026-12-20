<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Enums;

/** Where an AI output stands in human review. */
enum ReviewStatus: string
{
    case Waiting = 'waiting';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function canBecome(self $next): bool
    {
        return $this === self::Waiting && $next !== self::Waiting;
    }
}
