<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Enums;

enum AccountStatus: string
{
    case Active = 'active';
    case Suspended = 'suspended';
    case Closed = 'closed';

    public function canAuthenticate(): bool
    {
        return $this === self::Active;
    }

    public function isTerminal(): bool
    {
        return $this === self::Closed;
    }
}
