<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Enums;

enum MeasurementSource: string
{
    case Manual = 'manual';
    case Device = 'device';
}
