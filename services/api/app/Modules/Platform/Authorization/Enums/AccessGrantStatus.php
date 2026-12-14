<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Enums;

enum AccessGrantStatus: string
{
    case Active = 'active';
    case Expired = 'expired';
    case Revoked = 'revoked';

    public function isActive(): bool
    {
        return $this === self::Active;
    }
}
