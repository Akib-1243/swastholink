<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Telehealth\Enums;

enum TelehealthProvider: string
{
    case Internal = 'internal';
    case Livekit = 'livekit';
    case Jitsi = 'jitsi';
    case Daily = 'daily';
}
