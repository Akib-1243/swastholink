<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Conversations\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states a conversation may be in.
 *
 * A conversation is active while it is being had, and archived once it is
 * finished. An archived conversation is kept, because it is part of the record
 * of what was said.
 */
enum AiConversationStatus: string implements StepStatus
{
    case Active = 'active';
    case Archived = 'archived';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Active => [self::Archived],
            self::Archived => [],
        }, true);
    }
}
