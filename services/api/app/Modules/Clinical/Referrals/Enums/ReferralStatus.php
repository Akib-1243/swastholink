<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Referrals\Enums;

enum ReferralStatus: string
{
    case Sent = 'sent';
    case Accepted = 'accepted';
    case Declined = 'declined';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
