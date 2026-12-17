<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Communication\Enums;

enum CommunicationChannel: string
{
    case InApp = 'in_app';
    case Email = 'email';
    case Sms = 'sms';
}
