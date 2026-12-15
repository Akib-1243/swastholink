<?php

declare(strict_types=1);

namespace App\Modules\Privacy\RecordSharing\Enums;

/** Worked out when read, so it never waits for a job. */
enum ShareLinkStatus: string
{
    case Active = 'active';
    case Expired = 'expired';
    case Revoked = 'revoked';
}
