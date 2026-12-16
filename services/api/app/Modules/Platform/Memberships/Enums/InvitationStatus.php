<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Enums;

enum InvitationStatus: string
{
    case Open = 'open';
    case Accepted = 'accepted';
    case Revoked = 'revoked';
    case Expired = 'expired';
}
