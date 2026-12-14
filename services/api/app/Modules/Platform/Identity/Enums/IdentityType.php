<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Enums;

enum IdentityType: string
{
    case Patient = 'patient';
    case Professional = 'professional';
    case Organization = 'organization';

    /**
     * The participation kind reported to the Account application.
     */
    public function participationKind(): string
    {
        return match ($this) {
            self::Patient => 'patient',
            self::Professional => 'professional',
            self::Organization => 'organization',
        };
    }
}
