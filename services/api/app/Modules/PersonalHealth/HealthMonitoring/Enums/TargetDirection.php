<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Enums;

enum TargetDirection: string
{
    case Within = 'within';
    case Below = 'below';
    case Above = 'above';

    public function label(): string
    {
        return match ($this) {
            self::Within => 'within the target',
            self::Below => 'below the target',
            self::Above => 'above the target',
        };
    }
}
