<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEscalations\Enums;

enum CareEscalationSeverity: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
}
