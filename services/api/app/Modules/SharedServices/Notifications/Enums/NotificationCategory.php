<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Enums;

enum NotificationCategory: string
{
    case Appointments = 'appointments';
    case Results = 'results';
    case Billing = 'billing';
    case Care = 'care';
    case Security = 'security';
    case News = 'news';
}
