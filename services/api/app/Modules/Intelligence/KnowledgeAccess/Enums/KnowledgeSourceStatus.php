<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\KnowledgeAccess\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a knowledge source may be in.
 *
 * A source is drafted, approved when the assistant may rely on it, and retired
 * when it may no longer be relied on. A retired source is kept, because what
 * was said on the strength of it is part of the record.
 */
enum KnowledgeSourceStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Approved = 'approved';
    case Retired = 'retired';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Approved],
            self::Approved => [self::Retired],
            self::Retired => [],
        }, true);
    }
}
