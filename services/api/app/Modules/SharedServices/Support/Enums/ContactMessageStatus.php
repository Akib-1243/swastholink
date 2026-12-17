<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Enums;

use App\Shared\Contracts\StepStatus;

/** A wrong mark can be corrected. */
enum ContactMessageStatus: string implements StepStatus
{
    case New = 'new';
    case Handled = 'handled';
    case Spam = 'spam';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::New => [self::Handled, self::Spam],
            self::Handled => [self::Spam],
            self::Spam => [self::Handled],
        }, true);
    }
}
