<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\PatientEngagement\Enums;

enum EngagementChannel: string
{
    case InApp = 'in_app';
    case Email = 'email';
    case Sms = 'sms';
    case Phone = 'phone';
    case Visit = 'visit';
}
