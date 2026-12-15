<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Enums;

enum ConsentStatus: string
{
    case Requested = 'requested';
    case Denied = 'denied';
    case Active = 'active';
    case Revoked = 'revoked';
    /** Never stored: an active consent past its end date reads as expired. */
    case Expired = 'expired';
}
