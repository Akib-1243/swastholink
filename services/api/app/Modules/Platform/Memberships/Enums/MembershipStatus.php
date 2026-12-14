<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Enums;

enum MembershipStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Suspended = 'suspended';
    case Revoked = 'revoked';

    public function isActive(): bool
    {
        return $this === self::Active;
    }
}
