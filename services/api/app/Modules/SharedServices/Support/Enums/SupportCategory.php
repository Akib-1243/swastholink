<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Enums;

enum SupportCategory: string
{
    case Account = 'account';
    case Technical = 'technical';
    case Billing = 'billing';
    case Privacy = 'privacy';
    case Other = 'other';
}
