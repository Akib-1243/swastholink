<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Enums;

enum RetentionStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Retired = 'retired';
}
